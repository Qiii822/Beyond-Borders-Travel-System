<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Users seed.
 */
class UsersSeed extends BaseSeed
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
                'first_name' => 'John',
                'last_name' => 'Doe',
                'date_of_birth' => '1996-10-17',
                'gender' => 'male',
                'email' => 'testuser123@gmail.com',
                'phone_number' => '0444444444',
                'password' => '$2y$12$X.xLu5Y.lNu8pPsBdfmIT.VMyhymqy5.p42GVI1gr39txstRYopme',
                'created_at' => '2026-05-09 06:16:07',
                'roles' => 'customer',
                'profile_photo' => NULL,
                'nonce' => NULL,
                'nonce_expiry' => NULL,
            ],
            [
                'id' => 2,
                'first_name' => 'admin',
                'last_name' => 'user',
                'date_of_birth' => '1998-06-26',
                'gender' => 'prefer not to say',
                'email' => 'admin@example.com',
                'phone_number' => '0444444444',
                'password' => '$2y$12$aPC1zgtQ72XhWRc3eXoWJuer0PmrmIfTgD9Ut3cVOkUGQPY6SSoBO',
                'created_at' => '2026-05-14 05:50:48',
                'roles' => 'admin',
                'profile_photo' => NULL,
                'nonce' => NULL,
                'nonce_expiry' => NULL,
            ],
            [
                'id' => 3,
                'first_name' => 'James',
                'last_name' => 'Nguyen',
                'date_of_birth' => '1990-03-15',
                'gender' => 'male',
                'email' => 'james.nguyen@email.com',
                'phone_number' => '0412345678',
                'password' => '$2y$10$abc123hashedpassword1',
                'created_at' => '2025-01-10 09:15:00',
                'roles' => 'customer',
                'profile_photo' => NULL,
                'nonce' => NULL,
                'nonce_expiry' => NULL,
            ],
            [
                'id' => 4,
                'first_name' => 'Sarah',
                'last_name' => 'Mitchell',
                'date_of_birth' => '1985-07-22',
                'gender' => 'female',
                'email' => 'sarah.mitchell@email.com',
                'phone_number' => '0423456789',
                'password' => '$2y$10$abc123hashedpassword2',
                'created_at' => '2025-02-14 11:30:00',
                'roles' => 'customer',
                'profile_photo' => NULL,
                'nonce' => NULL,
                'nonce_expiry' => NULL,
            ],
            [
                'id' => 5,
                'first_name' => 'David',
                'last_name' => 'Chen',
                'date_of_birth' => '1992-11-08',
                'gender' => 'male',
                'email' => 'david.chen@email.com',
                'phone_number' => '0434567890',
                'password' => '$2y$10$abc123hashedpassword3',
                'created_at' => '2025-03-05 08:45:00',
                'roles' => 'customer',
                'profile_photo' => NULL,
                'nonce' => NULL,
                'nonce_expiry' => NULL,
            ],
            [
                'id' => 6,
                'first_name' => 'Michael',
                'last_name' => 'Patel',
                'date_of_birth' => '1995-09-17',
                'gender' => 'male',
                'email' => 'michael.patel@email.com',
                'phone_number' => '0456789012',
                'password' => '$2y$10$abc123hashedpassword5',
                'created_at' => '2025-04-01 10:20:00',
                'roles' => 'customer',
                'profile_photo' => NULL,
                'nonce' => NULL,
                'nonce_expiry' => NULL,
            ],
        ];

        $table = $this->table('users');
        $table->insert($data)->save();
    }
}
