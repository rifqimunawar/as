<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DepositsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('deposits')->delete();
        
        \DB::table('deposits')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => NULL,
                'bank_penerima' => 'BRI',
                'nomor_rekening_penerima' => '4073 0101 2966 508',
                'atas_nama_penerima' => 'RIFQI MUNAWAR RIDWAN',
                'nominal_deposit' => 900000,
                'nama_pengirim' => 'restu',
                'img' => 'bukti_deposito_20250928153710.jpg',
                'created_by' => 'rifqimunawar',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 15:37:10',
                'updated_at' => '2025-09-28 15:37:10',
            ),
        ));
        
        
    }
}