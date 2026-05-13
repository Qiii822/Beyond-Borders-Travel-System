<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Packages Controller
 *
 * @property \App\Model\Table\PackagesTable $Packages
 */
class PackagesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication->allowUnauthenticated(['view']);
    }

    // ── Index ──────────────────────────────────────────────────────────────

    public function index()
    {
        $query = $this->Packages->find();
        $packages = $this->paginate($query);
        $this->set(compact('packages'));
    }

    // ── View ───────────────────────────────────────────────────────────────

    public function view($id = null)
    {
        $package = $this->Packages->get($id, contain: [
            'PackageFlights' => ['Flights' => ['Airlines', 'DepartureAirports', 'ArrivalAirports']],
            'PackageHotels'  => ['Hotels'],
            'PackageItems'   => ['Items'],
        ]);
        $this->set(compact('package'));
    }

    // ── Add ────────────────────────────────────────────────────────────────

    public function add()
    {
        $package = $this->Packages->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $package = $this->Packages->patchEntity($package, [
                'name'        => $data['name'] ?? '',
                'description' => $data['description'] ?? '',
                'base_price'  => $data['base_price'] ?? 0,
            ]);

            // Handle image upload
            $imageFile = $this->request->getUploadedFile('image_path');
            if ($imageFile && $imageFile->getError() === UPLOAD_ERR_OK) {
                $uploadDir = WWW_ROOT . 'uploads' . DS . 'packages' . DS;
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = strtolower(pathinfo($imageFile->getClientFilename(), PATHINFO_EXTENSION));
                $filename = uniqid('pkg_') . '.' . $ext;
                $imageFile->moveTo($uploadDir . $filename);
                $package->image_path = 'uploads/packages/' . $filename;
            }

            $conn = $this->Packages->getConnection();
            $conn->begin();

            try {
                if (!$this->Packages->save($package)) {
                    throw new \RuntimeException('Failed to save package.');
                }

                $flightIds    = array_filter(array_map('intval', explode(',', $data['flight_ids'] ?? '')));
                $hotelEntries = json_decode($data['hotel_entries'] ?? '[]', true) ?? [];
                $itemEntries  = json_decode($data['item_entries']  ?? '[]', true) ?? [];

                $pfTable = $this->Packages->PackageFlights;
                foreach ($flightIds as $fid) {
                    $pf = $pfTable->newEntity(['package_id' => $package->id, 'flight_id' => $fid]);
                    if (!$pfTable->save($pf)) throw new \RuntimeException("Failed flight #$fid.");
                }

                $phTable = $this->Packages->PackageHotels;
                foreach ($hotelEntries as $entry) {
                    $hid = (int)($entry['hotel_id'] ?? 0); $nights = max(1,(int)($entry['nights'] ?? 1));
                    if ($hid < 1) continue;
                    $ph = $phTable->newEntity(['package_id' => $package->id, 'hotel_id' => $hid, 'nights' => $nights]);
                    if (!$phTable->save($ph)) throw new \RuntimeException("Failed hotel #$hid.");
                }

                $piTable = $this->Packages->PackageItems;
                foreach ($itemEntries as $entry) {
                    $iid = (int)($entry['item_id'] ?? 0); $qty = max(1,(int)($entry['quantity'] ?? 1));
                    if ($iid < 1) continue;
                    $pi = $piTable->newEntity(['package_id' => $package->id, 'item_id' => $iid, 'quantity' => $qty]);
                    if (!$piTable->save($pi)) throw new \RuntimeException("Failed item #$iid.");
                }

                $conn->commit();
                $this->Flash->success(__('Package created successfully.'));
                return $this->redirect(['action' => 'index']);

            } catch (\Throwable $e) {
                $conn->rollback();
                $this->Flash->error(__('Could not save package: ') . $e->getMessage());
            }
        }

        $this->set(compact('package'));

        $this->render('edit');
    }

    // ── Edit ───────────────────────────────────────────────────────────────

    public function edit($id = null)
    {
        $package = $this->Packages->get($id, contain: [
            'PackageFlights' => ['Flights' => ['Airlines', 'DepartureAirports', 'ArrivalAirports']],
            'PackageHotels'  => ['Hotels'],
            'PackageItems'   => ['Items'],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Handle flight IDs submitted as comma-separated string or array
            $flightIds = [];
            if (!empty($data['flight_ids'])) {
                $raw = $data['flight_ids'];
                $flightIds = is_array($raw)
                    ? array_map('intval', $raw)
                    : array_filter(array_map('intval', explode(',', $raw)));
            }

            // Handle hotel IDs (JSON: [{hotel_id, nights}])
            $hotelEntries = [];
            if (!empty($data['hotel_entries'])) {
                $decoded = json_decode($data['hotel_entries'], true);
                if (is_array($decoded)) {
                    $hotelEntries = $decoded;
                }
            }

            // Handle item IDs (JSON: [{item_id, quantity}])
            $itemEntries = [];
            if (!empty($data['item_entries'])) {
                $decoded = json_decode($data['item_entries'], true);
                if (is_array($decoded)) {
                    $itemEntries = $decoded;
                }
            }

            // Patch core fields only
            $package = $this->Packages->patchEntity($package, [
                'name'        => $data['name'] ?? $package->name,
                'description' => $data['description'] ?? $package->description,
                'base_price'  => $data['base_price'] ?? $package->base_price,
            ]);

            // Handle image upload
            $imageFile = $this->request->getUploadedFile('image_path');
            if ($imageFile && $imageFile->getError() === UPLOAD_ERR_OK) {
                $uploadDir = WWW_ROOT . 'uploads' . DS . 'packages' . DS;
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = strtolower(pathinfo($imageFile->getClientFilename(), PATHINFO_EXTENSION));
                $filename = uniqid('pkg_') . '.' . $ext;
                $imageFile->moveTo($uploadDir . $filename);

                // Delete old image if one exists
                if ($package->image_path) {
                    $oldPath = WWW_ROOT . $package->image_path;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $package->image_path = 'uploads/packages/' . $filename;
            }

            $conn = $this->Packages->getConnection();
            $conn->begin();

            try {
                if (!$this->Packages->save($package)) {
                    throw new \RuntimeException('Failed to save package core fields.');
                }

                // ── Flights ────────────────────────────────────────────────
                $pfTable = $this->Packages->PackageFlights;
                $pfTable->deleteAll(['package_id' => $package->id]);
                foreach ($flightIds as $fid) {
                    $pf = $pfTable->newEntity(['package_id' => $package->id, 'flight_id' => $fid]);
                    if (!$pfTable->save($pf)) {
                        throw new \RuntimeException("Failed to save package_flight for flight #$fid.");
                    }
                }

                // ── Hotels ─────────────────────────────────────────────────
                $phTable = $this->Packages->PackageHotels;
                $phTable->deleteAll(['package_id' => $package->id]);
                foreach ($hotelEntries as $entry) {
                    $hid    = (int)($entry['hotel_id'] ?? 0);
                    $nights = max(1, (int)($entry['nights'] ?? 1));
                    if ($hid < 1) continue;
                    $ph = $phTable->newEntity(['package_id' => $package->id, 'hotel_id' => $hid, 'nights' => $nights]);
                    if (!$phTable->save($ph)) {
                        throw new \RuntimeException("Failed to save package_hotel for hotel #$hid.");
                    }
                }

                // ── Items ──────────────────────────────────────────────────
                $piTable = $this->Packages->PackageItems;
                $piTable->deleteAll(['package_id' => $package->id]);
                foreach ($itemEntries as $entry) {
                    $iid = (int)($entry['item_id'] ?? 0);
                    $qty = max(1, (int)($entry['quantity'] ?? 1));
                    if ($iid < 1) continue;
                    $pi = $piTable->newEntity(['package_id' => $package->id, 'item_id' => $iid, 'quantity' => $qty]);
                    if (!$piTable->save($pi)) {
                        throw new \RuntimeException("Failed to save package_item for item #$iid.");
                    }
                }

                $conn->commit();
                $this->Flash->success(__('Package updated successfully.'));
                return $this->redirect(['action' => 'index']);

            } catch (\Throwable $e) {
                $conn->rollback();
                $this->Flash->error(__('Could not save package: ') . $e->getMessage());
            }
        }

        $this->set(compact('package'));
    }

    // ── Delete ─────────────────────────────────────────────────────────────

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $package = $this->Packages->get($id);
        if ($this->Packages->delete($package)) {
            $this->Flash->success(__('The package has been deleted.'));
        } else {
            $this->Flash->error(__('The package could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    // ── AJAX: search flights ───────────────────────────────────────────────

    public function searchFlights()
    {
        $this->request->allowMethod(['get']);
        $this->viewBuilder()->disableAutoLayout();

        $q           = trim((string)$this->request->getQuery('q', ''));
        $airlineId   = $this->request->getQuery('airline_id');
        $departCode  = trim((string)$this->request->getQuery('departure', ''));
        $arrivalCode = trim((string)$this->request->getQuery('arrival', ''));
        $dateFrom    = $this->request->getQuery('date_from');

        $query = $this->fetchTable('Flights')
            ->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->limit(30);

        if ($q !== '') {
            $query->where([
                'OR' => [
                    'Airlines.name LIKE'          => "%$q%",
                    'DepartureAirports.code LIKE' => "%$q%",
                    'DepartureAirports.city LIKE' => "%$q%",
                    'ArrivalAirports.code LIKE'   => "%$q%",
                    'ArrivalAirports.city LIKE'   => "%$q%",
                ],
            ]);
        }
        if (!empty($airlineId)) {
            $query->andWhere(['Flights.airline_id' => (int)$airlineId]);
        }
        if ($departCode !== '') {
            $query->andWhere(['DepartureAirports.code LIKE' => "%$departCode%"]);
        }
        if ($arrivalCode !== '') {
            $query->andWhere(['ArrivalAirports.code LIKE' => "%$arrivalCode%"]);
        }
        if (!empty($dateFrom)) {
            $query->andWhere(['Flights.departure_time >=' => $dateFrom . ' 00:00:00']);
        }

        $results = [];
        foreach ($query->all() as $f) {
            $results[] = [
                'id'        => $f->id,
                'airline'   => $f->airline->name ?? '—',
                'from_code' => $f->departure_airport->code ?? '?',
                'from_city' => $f->departure_airport->city ?? '',
                'to_code'   => $f->arrival_airport->code ?? '?',
                'to_city'   => $f->arrival_airport->city ?? '',
                'departs'   => $f->departure_time?->format('d M Y H:i') ?? '',
                'arrives'   => $f->arrival_time?->format('d M Y H:i') ?? '',
                'price'     => (float)$f->price,
            ];
        }

        $this->response = $this->response->withType('application/json');
        $this->response->getBody()->write(json_encode($results));
    return $this->response;
    }

    public function gallery()
    {
        $packages = $this->Packages->find()
            ->contain(['PackageFlights', 'PackageHotels', 'PackageItems'])
            ->all();

        $this->set(compact('packages'));
    }

    // ── AJAX: search hotels ────────────────────────────────────────────────

    public function searchHotels()
    {
        $this->request->allowMethod(['get']);
        $this->viewBuilder()->disableAutoLayout();

        $q        = trim((string)$this->request->getQuery('q', ''));
        $stars    = $this->request->getQuery('stars');
        $maxPrice = $this->request->getQuery('max_price');

        $query = $this->fetchTable('Hotels')
            ->find()
            ->contain(['Countries'])
            ->limit(30);

        if ($q !== '') {
            $query->where([
                'OR' => [
                    'Hotels.name LIKE'            => "%$q%",
                    'Hotels.city LIKE'            => "%$q%",
                    'Countries.country_name LIKE' => "%$q%",
                ],
            ]);
        }
        if (!empty($stars)) {
            $query->andWhere(['Hotels.star_rating' => (int)$stars]);
        }
        if (!empty($maxPrice)) {
            $query->andWhere(['Hotels.price_per_night <=' => (float)$maxPrice]);
        }

        $results = [];
        foreach ($query->all() as $h) {
            $results[] = [
                'id'              => $h->id,
                'name'            => $h->name,
                'city'            => $h->city,
                'country'         => $h->country->country_name ?? '—',
                'stars'           => $h->star_rating,
                'price_per_night' => (float)$h->price_per_night,
            ];
        }

        $this->response = $this->response->withType('application/json');
        $this->response->getBody()->write(json_encode($results));
        return $this->response;
    }

    // ── AJAX: list items ───────────────────────────────────────────────────

    public function searchItems()
    {
        $this->request->allowMethod(['get']);
        $this->viewBuilder()->disableAutoLayout();

        $q        = trim((string)$this->request->getQuery('q', ''));
        $category = $this->request->getQuery('category');

        $query = $this->fetchTable('Items')->find()->limit(60);

        if ($q !== '') {
            $query->where(['OR' => [
                'Items.name LIKE'        => "%$q%",
                'Items.description LIKE' => "%$q%",
            ]]);
        }
        if (!empty($category)) {
            $query->andWhere(['Items.category' => $category]);
        }

        $results = [];
        foreach ($query->all() as $i) {
            $results[] = [
                'id'          => $i->id,
                'name'        => $i->name,
                'description' => $i->description ?? '',
                'category'    => $i->category,
                'price'       => (float)$i->price,
            ];
        }

        $this->response = $this->response->withType('application/json');
        $this->response->getBody()->write(json_encode($results));
        return $this->response;
    }
<<<<<<< src/Controller/PackagesController.php
=======

    public function gallery()
    {
        $packages = $this->Packages->find()
            ->contain(['PackageFlights', 'PackageHotels', 'PackageItems'])
            ->all();

        $this->set(compact('packages'));
    }
>>>>>>> src/Controller/PackagesController.php
}
