<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Enquiries seed.
 */
class EnquiriesSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/5/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'user_id' => 3,
                'first_name' => 'James',
                'last_name' => 'Nguyen',
                'email' => 'james.nguyen@email.com',
                'message' => 'I love your website I bet you worked hard on it.',
                'status' => 'reviewed',
                'date' => '2025-04-10 09:00:00',
                'created' => '2025-04-10 09:00:00',
                'modified' => '2025-04-11 10:30:00',
            ],
            [
                'id' => 2,
                'user_id' => 4,
                'first_name' => 'Sarah',
                'last_name' => 'Mitchell',
                'email' => 'sarah.mitchell@email.com',
                'message' => 'Can I request a special meal option for my upcoming flight? I have a gluten intolerance.',
                'status' => 'reviewed',
                'date' => '2025-04-12 13:45:00',
                'created' => '2025-04-12 13:45:00',
                'modified' => '2025-04-13 09:15:00',
            ],
            [
                'id' => 3,
                'user_id' => 5,
                'first_name' => 'David',
                'last_name' => 'Chen',
                'email' => 'david.chen@email.com',
                'message' => 'I need to change the departure date on my booking. Is there a fee associated with date changes?',
                'status' => 'pending',
                'date' => '2025-04-15 16:20:00',
                'created' => '2025-04-15 16:20:00',
                'modified' => '2025-04-15 16:20:00',
            ],
            [
                'id' => 4,
                'user_id' => NULL,
                'first_name' => 'Lucy',
                'last_name' => 'Anderson',
                'email' => 'lucy.anderson@email.com',
                'message' => 'Hi, I am interested in business class options for a flight from Sydney to Melbourne next month.',
                'status' => 'pending',
                'date' => '2025-04-18 11:00:00',
                'created' => '2025-04-18 11:00:00',
                'modified' => '2025-04-18 11:00:00',
            ],
            [
                'id' => 5,
                'user_id' => 6,
                'first_name' => 'Michael',
                'last_name' => 'Patel',
                'email' => 'michael.patel@email.com',
                'message' => 'I accidentally booked the wrong return date. Could you please assist me in correcting this as soon as possible?',
                'status' => 'pending',
                'date' => '2025-04-20 08:30:00',
                'created' => '2025-04-20 08:30:00',
                'modified' => '2025-04-20 08:30:00',
            ],
        ];

        $table = $this->table('enquiries');
        $table->insert($data)->save();
    }
}
