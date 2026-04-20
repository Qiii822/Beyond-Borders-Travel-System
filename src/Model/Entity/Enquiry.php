<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Enquiry Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $message
 * @property string $status
 * @property \Cake\I18n\DateTime|null $date
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class Enquiry extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'first_name' => true,
        'last_name' => true,
        'email' => true,
        'message' => true,
        'status' => true,
        'date' => true,
        'created' => true,
        'modified' => true,
    ];
}
