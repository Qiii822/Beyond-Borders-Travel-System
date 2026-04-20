<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class EnquiryGuest extends Entity
{
    protected array $_accessible = [
        'enquiry_id' => true,
        'first_name' => true,
        'last_name' => true,
        'date_of_birth' => true,
        'gender' => true,
        'seat_preference' => true,
        'created' => true,
    ];
}
