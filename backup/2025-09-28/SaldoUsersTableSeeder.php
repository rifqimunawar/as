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
        
        
        
    }
}