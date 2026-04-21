<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class FlightEnquiry extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'cabin_type' => true,
        'trip_type' => true,
        'number_of_passengers' => true,
        'status' => true,
        'special_requests' => true,
        'date' => true,
        'created' => true,
        'modified' => true,
        'enquiry_passengers' => true,
        'flight_enquiry_flights' => true,
    ];

    protected array $_virtual = ['total_passengers'];

    protected function _getTotalPassengers()
    {
        $count = 1; // Booker is always included
        if (isset($this->enquiry_passengers) && is_array($this->enquiry_passengers)) {
            $count += count($this->enquiry_passengers);
        }
        return $count;
    }
}
