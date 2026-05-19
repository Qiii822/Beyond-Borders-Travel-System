<?php
declare(strict_types=1);

namespace App\Service;

/**
 * PassengerService
 *
 * Handles building and validating the passenger list submitted via the
 * booking information form.
 */
class PassengerService
{
    /**
     * Build a structured passenger list from raw form data.
     *
     * The first passenger is always the lead traveller (top-level form fields).
     * Additional passengers come from $data['passengers'][].
     *
     * @param array $data         Raw POST data from the information form.
     * @param int   $numPassengers Total number of passengers expected.
     * @return array
     */
    public function buildList(array $data, int $numPassengers): array
    {
        $passengers = [[
            'first_name'    => $data['first_name'] ?? '',
            'last_name'     => $data['last_name'] ?? '',
            'email'         => $data['email'] ?? '',
            'date_of_birth' => $data['date_of_birth'] ?? '',
            'gender'        => $data['gender'] ?? '',
        ]];

        if ($numPassengers > 1 && !empty($data['passengers'])) {
            foreach ($data['passengers'] as $p) {
                $passengers[] = [
                    'first_name'    => $p['first_name'] ?? '',
                    'last_name'     => $p['last_name'] ?? '',
                    'date_of_birth' => $p['date_of_birth'] ?? '',
                    'gender'        => $p['gender'] ?? '',
                ];
            }
        }

        return $passengers;
    }

    /**
     * Validate an Australian phone number.
     *
     * Returns a user-facing error string on failure, or null on success.
     *
     * @param string $phone Raw phone value from the form.
     * @return string|null
     */
    public function validatePhone(string $phone): ?string
    {
        $phone = trim($phone);

        if (empty($phone)) {
            return 'Lead traveller: phone number is required.';
        }

        $clean = preg_replace('/\s+/', '', $phone);

        if (!preg_match('/^0[2-478][0-9]{8}$/', $clean)) {
            return 'Phone number must be a valid Australian number (10 digits starting with 02–04, 07–08).';
        }

        return null;
    }

    /**
     * Validate that all required passenger fields are present and that the
     * number of complete passengers matches the required count.
     *
     * Returns a user-facing error string on failure, or null on success.
     *
     * @param array $passengers  Passenger list from buildList().
     * @param int   $required    Number of passengers required.
     * @return string|null
     */
    public function validatePassengers(array $passengers, int $required): ?string
    {
        $complete = 0;

        foreach ($passengers as $index => $p) {
            $filled = array_filter(array_map('trim', $p));
            $num    = $index + 1;

            if (empty($filled)) {
                continue;
            }

            foreach (['first_name', 'last_name', 'date_of_birth', 'gender'] as $field) {
                if (empty(trim($p[$field] ?? ''))) {
                    $label = ucfirst(str_replace('_', ' ', $field));
                    return "Passenger {$num}: {$label} is required when any field is filled.";
                }
            }

            $complete++;
        }

        if ($complete < $required) {
            return "You have {$required} passengers but only {$complete} complete set(s) of details. "
                . 'Please complete all traveller information.';
        }

        return null;
    }
}