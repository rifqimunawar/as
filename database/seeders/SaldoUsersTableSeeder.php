<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SaldoUsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('saldo_users')->delete();
        
        \DB::table('saldo_users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => '2',
                'saldo' => 10000,
                'created_by' => 'unknown',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 14:57:27',
                'updated_at' => '2025-09-28 14:57:27',
            ),
        ));
        
        
    }
}