<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Routing\Router;
use Stripe\StripeClient;

/**
 * Payment Component
 *
 * Handles Stripe Checkout session creation and retrieval.
 * Supports both flight and hotel bookings via a shared line-item interface.
 */
class PaymentComponent extends Component
{
    // =========================================================================
    // Stripe client
    // =========================================================================

    /**
     * Returns a configured Stripe client.
     *
     * @return StripeClient
     * @throws \RuntimeException If Stripe.secretKey is not set in config.
     */
    public function getStripeClient(): StripeClient
    {
        $apiKey = Configure::read('Stripe.secretKey');
        if (empty($apiKey)) {
            throw new \RuntimeException('Stripe secret key is not configured.');
        }

        return new StripeClient($apiKey);
    }

    // =========================================================================
    // Generic checkout session
    // =========================================================================

    /**
     * Creates a Stripe Checkout session from pre-built line items.
     *
     * This is the shared method used by both flight and hotel flows.
     * Callers build their own line items and pass success/cancel URLs so
     * this method stays domain-agnostic.
     *
     * @param array       $lineItems    Stripe line-item arrays.
     * @param string      $successUrl   URL Stripe redirects to on payment success.
     * @param string      $cancelUrl    URL Stripe redirects to when the user cancels.
     * @param int         $bookingId    Stored in Stripe session metadata for reference.
     * @param string|null $customerEmail Pre-fills the email field on the Checkout page.
     * @return string|null Stripe Checkout URL on success, null on failure.
     */
    public function createCheckoutSession(
        array $lineItems,
        string $successUrl,
        string $cancelUrl,
        int $bookingId,
        ?string $customerEmail
    ): ?string {
        $controller = $this->getController();

        $controller->log("Creating Stripe session for booking #{$bookingId} with " . count($lineItems) . ' line item(s).');

        try {
            $session = $this->getStripeClient()->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'mode'                 => 'payment',
                'line_items'           => $lineItems,
                'success_url'          => $successUrl,
                'cancel_url'           => $cancelUrl,
                'customer_email'       => $customerEmail,
                'metadata'             => [
                    'booking_id' => (string)$bookingId,
                ],
            ]);

            $controller->log('Stripe session created: ' . $session->id);
            return $session->url;
        } catch (\Exception $e) {
            $controller->log('ERROR: Stripe checkout creation failed: ' . $e->getMessage());
            return null;
        }
    }

    // =========================================================================
    // Domain-specific helpers — build line items then call createCheckoutSession
    // =========================================================================

    /**
     * Creates a Stripe Checkout session for a flight booking.
     *
     * Fetches outbound (and optionally return) flight details, builds line items,
     * then delegates to createCheckoutSession().
     *
     * @param int         $bookingId     The saved FlightBooking ID.
     * @param array       $selection     Flight selection data from session.
     * @param string|null $customerEmail Customer email for Stripe pre-fill.
     * @return string|null Checkout URL on success, null on failure.
     */
    public function createFlightCheckoutSession(int $bookingId, array $selection, ?string $customerEmail): ?string
    {
        $flightsTable = $this->getController()->fetchTable('Flights');
        $lineItems    = [];

        $outbound   = $flightsTable->get($selection['selected_outbound_id'], [
            'contain' => ['DepartureAirports', 'ArrivalAirports'],
        ]);
        $passengers = (int)($selection['passengers'] ?? 1);
        $cabinClass = $selection['seat_type'] ?? 'Economy';

        $lineItems[] = $this->_flightLineItem('Outbound Flight', $outbound, $passengers, $cabinClass);

        if (($selection['trip_type'] ?? null) === 'return' && !empty($selection['selected_return_id'])) {
            $return      = $flightsTable->get($selection['selected_return_id'], [
                'contain' => ['DepartureAirports', 'ArrivalAirports'],
            ]);
            $lineItems[] = $this->_flightLineItem('Return Flight', $return, $passengers, $cabinClass);
        }

        $successUrl = Router::url([
                'controller' => 'Bookings',
                'action'     => 'paymentSuccess',
                $bookingId,
            ], true) . '?session_id={CHECKOUT_SESSION_ID}';

        $cancelUrl = Router::url([
            'controller' => 'Flights',
            'action'     => 'confirm',
            '?'          => [
                'selected_outbound' => $selection['selected_outbound_id'],
                'selected_return'   => $selection['selected_return_id'] ?? null,
            ],
        ], true);

        return $this->createCheckoutSession($lineItems, $successUrl, $cancelUrl, $bookingId, $customerEmail);
    }

    /**
     * Creates a Stripe Checkout session for a hotel booking.
     *
     * Fetches hotel details, calculates the nightly total, builds a single
     * line item, then delegates to createCheckoutSession().
     *
     * @param int         $bookingId     The saved HotelBooking ID.
     * @param array       $selection     Hotel selection data from session.
     * @param string|null $customerEmail Customer email for Stripe pre-fill.
     * @return string|null Checkout URL on success, null on failure.
     */
    public function createHotelCheckoutSession(int $bookingId, array $selection, ?string $customerEmail): ?string
    {
        $hotel  = $this->getController()->fetchTable('Hotels')->get($selection['hotel_id']);
        $nights = (int)($selection['nights'] ?? 1);
        $guests = (int)($selection['guests'] ?? 1);

        $totalCents = (int)round((float)$selection['price'] * 100);

        $description = sprintf(
            '%s — %d night%s, %d guest%s (%s to %s)',
            $hotel->name,
            $nights,
            $nights === 1 ? '' : 's',
            $guests,
            $guests === 1 ? '' : 's',
            $selection['check_in_date'],
            $selection['check_out_date']
        );

        $lineItems = [[
            'price_data' => [
                'currency'     => 'aud',
                'product_data' => ['name' => $description],
                'unit_amount'  => $totalCents,
            ],
            'quantity' => 1,
        ]];

        $successUrl = Router::url([
                'controller' => 'Bookings',
                'action'     => 'paymentSuccess',
                $bookingId,
            ], true) . '?session_id={CHECKOUT_SESSION_ID}';

        $cancelUrl = Router::url([
            'controller' => 'Hotels',
            'action'     => 'confirm',
            $selection['hotel_id'],
            '?'          => [
                'check_in'  => $selection['check_in_date'],
                'check_out' => $selection['check_out_date'],
                'guests'    => $guests,
            ],
        ], true);

        return $this->createCheckoutSession($lineItems, $successUrl, $cancelUrl, $bookingId, $customerEmail);
    }

    /**
     * Creates a Stripe Checkout session for a package booking.
     *
     * Fetches package details, builds line items for flights, hotels, and extras,
     * then delegates to createCheckoutSession().
     *
     * @param int         $bookingId     The saved Booking ID (unified booking).
     * @param array       $packageData   Package data including base_price.
     * @param int         $passengers    Number of passengers for the package.
     * @param string|null $customerEmail Customer email for Stripe pre-fill.
     * @return string|null Checkout URL on success, null on failure.
     */
    public function createPackageCheckoutSession(
        int $bookingId,
        array $packageData,
        int $passengers,
        ?string $customerEmail
    ): ?string {
        $packagesTable = $this->getController()->fetchTable('Packages');
        $packageId     = $packageData['id'];

        $package = $packagesTable->get($packageId, [
            'contain' => [
                'PackageFlights' => ['Flights' => ['Airlines', 'DepartureAirports', 'ArrivalAirports']],
                'PackageHotels'  => ['Hotels'],
                'PackageItems'   => ['Items'],
            ],
        ]);

        $lineItems = [];

        // Add flights to line items
        if (!empty($package->package_flights)) {
            foreach ($package->package_flights as $pf) {
                if ($pf->flight) {
                    $lineItems[] = $this->_flightLineItem(
                        'Package Flight',
                        $pf->flight,
                        $passengers,
                        'Economy'
                    );
                }
            }
        }

        // Add hotel to line items
        if (!empty($package->package_hotels)) {
            foreach ($package->package_hotels as $ph) {
                if ($ph->hotel) {
                    $nightsCents = (int)round((float)($ph->hotel->price_per_night ?? 0) * 100);
                    $hotelCents  = $nightsCents * ($ph->nights ?? 1);

                    $lineItems[] = [
                        'price_data' => [
                            'currency'     => 'aud',
                            'product_data' => [
                                'name' => sprintf(
                                    'Package Hotel: %s — %d night%s',
                                    $ph->hotel->name,
                                    $ph->nights ?? 1,
                                    ($ph->nights ?? 1) === 1 ? '' : 's'
                                ),
                            ],
                            'unit_amount' => $hotelCents,
                        ],
                        'quantity' => 1,
                    ];
                }
            }
        }

        // Add extras/items to line items
        if (!empty($package->package_items)) {
            foreach ($package->package_items as $pi) {
                if ($pi->item) {
                    $itemCents = (int)round((float)($pi->item->price ?? 0) * 100);

                    $lineItems[] = [
                        'price_data' => [
                            'currency'     => 'aud',
                            'product_data' => [
                                'name' => sprintf(
                                    'Package Extra: %s (Qty: %d)',
                                    $pi->item->name,
                                    $pi->quantity ?? 1
                                ),
                            ],
                            'unit_amount' => $itemCents,
                        ],
                        'quantity' => $pi->quantity ?? 1,
                    ];
                }
            }
        }

        // If no items were added, use the base price
        if (empty($lineItems)) {
            $baseCents = (int)round((float)$package->base_price * 100);
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'aud',
                    'product_data' => ['name' => 'Package: ' . $package->name],
                    'unit_amount'  => $baseCents,
                ],
                'quantity' => 1,
            ];
        }

        $successUrl = Router::url([
                'controller' => 'Bookings',
                'action'     => 'paymentSuccess',
                $bookingId,
            ], true) . '?session_id={CHECKOUT_SESSION_ID}';

        $cancelUrl = Router::url([
            'controller' => 'Packages',
            'action'     => 'view',
            $packageId,
        ], true);

        return $this->createCheckoutSession($lineItems, $successUrl, $cancelUrl, $bookingId, $customerEmail);
    }

    // =========================================================================
    // Session retrieval (shared)
    // =========================================================================

    /**
     * Retrieves and returns a Stripe Checkout session by ID.
     *
     * Use payment_status === 'paid' to verify a successful payment.
     *
     * @param string $sessionId The CHECKOUT_SESSION_ID from the success URL query string.
     * @return object|null Stripe session object, or null if retrieval fails.
     */
    public function getStripeSession(string $sessionId): ?object
    {
        try {
            $session = $this->getStripeClient()->checkout->sessions->retrieve($sessionId);
            $this->getController()->log(
                'Stripe session retrieved: ID=' . $session->id . ' | Status=' . $session->payment_status
            );
            return $session;
        } catch (\Exception $e) {
            $this->getController()->log(
                'ERROR: Stripe session retrieval failed for ID ' . $sessionId . ': ' . $e->getMessage()
            );
            return null;
        }
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    /**
     * Builds a single Stripe line-item array for one flight leg.
     *
     * @param string $label      'Outbound Flight' or 'Return Flight'.
     * @param object $flight     Flight entity with departure/arrival airports.
     * @param int    $passengers Number of passengers.
     * @param string $cabinClass Cabin class label.
     * @return array Stripe line-item array.
     */
    private function _flightLineItem(string $label, object $flight, int $passengers, string $cabinClass): array
    {
        $name = sprintf(
            '%s: %s (%s) → %s (%s) — %d %s, %s',
            $label,
            $flight->departure_airport->name,
            $flight->departure_airport->code,
            $flight->arrival_airport->name,
            $flight->arrival_airport->code,
            $passengers,
            $passengers === 1 ? 'Passenger' : 'Passengers',
            $cabinClass
        );

        return [
            'price_data' => [
                'currency'     => 'aud',
                'product_data' => ['name' => $name],
                'unit_amount'  => (int)round($flight->price * 100 * $passengers),
            ],
            'quantity' => 1,
        ];
    }
}
