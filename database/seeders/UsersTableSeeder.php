<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Administrator',
                'username' => 'admin',
                'role_id' => 1,
                'saldo_id' => NULL,
                'phone' => NULL,
                'img' => 'profile-default.jpg',
                'email' => 'admin@gmail.com',
                'email_verified_at' => '2025-07-26 08:15:08',
                'password' => '$2y$12$thoIWdW2R27/PLRHG6t9V.DwsrL/bla3Asd6f9VRwx7OiZ0qHNwJK',
                'remember_token' => 'KJbaziS8UUXUTI2naXE62C8VZiGpCqEBL8lfRTFsYCNaKp1kkT1vLu47ILHH',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 08:15:08',
                'updated_at' => '2025-07-27 06:00:15',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'rifqi munawar',
                'username' => 'rifqimunawar',
                'role_id' => 3,
                'saldo_id' => '1',
                'phone' => '085161145097',
                'img' => 'profile-default.jpg',
                'email' => 'rifqi@qhopes.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$xbqmVrr6l0OmZNFkwOQKV..7vJjkkVRQrsbJ/jsx5xtvAgNNxeiAe',
                'remember_token' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 14:57:27',
                'updated_at' => '2025-09-28 14:57:27',
            ),
        ));
        
        
    }
}