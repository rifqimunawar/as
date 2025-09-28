<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserPaymentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('user_payments')->delete();
        
        \DB::table('user_payments')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => '2',
                'payment_method' => 'bank',
                'bank_name' => 'bri',
                'emoney_name' => NULL,
                'nama_rekening' => 'Rifqi Munawar',
                'nomor_rekening' => '456789876567',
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