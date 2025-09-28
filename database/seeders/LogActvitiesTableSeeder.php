<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LogActvitiesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('log_actvities')->delete();
        
        \DB::table('log_actvities')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:10',
                'updated_at' => '2025-07-26 11:28:10',
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:43',
                'updated_at' => '2025-07-26 11:28:43',
            ),
            2 => 
            array (
                'id' => 3,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:59',
                'updated_at' => '2025-07-26 11:28:59',
            ),
            3 => 
            array (
                'id' => 4,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:29:47',
                'updated_at' => '2025-07-26 11:29:47',
            ),
            4 => 
            array (
                'id' => 5,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '4',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:30:09',
                'updated_at' => '2025-07-26 11:30:09',
            ),
            5 => 
            array (
                'id' => 6,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:30:31',
                'updated_at' => '2025-07-26 11:30:31',
            ),
            6 => 
            array (
                'id' => 7,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '6',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:04:14',
                'updated_at' => '2025-07-26 12:04:14',
            ),
            7 => 
            array (
                'id' => 8,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": null,
"deleted_at": "2025-07-26T12:04:41.000000Z",
"created_at": "2025-07-26T11:28:43.000000Z",
"updated_at": "2025-07-26T12:04:41.000000Z"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:04:41',
                'updated_at' => '2025-07-26 12:04:41',
            ),
            8 => 
            array (
                'id' => 9,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '7',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:09:59',
                'updated_at' => '2025-07-26 12:09:59',
            ),
            9 => 
            array (
                'id' => 10,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '7',
                'changes' => '{
"id": 7,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": "<i class=\\"fa fa-laptop\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": null,
"deleted_at": "2025-07-26T12:10:52.000000Z",
"created_at": "2025-07-26T12:09:58.000000Z",
"updated_at": "2025-07-26T12:10:52.000000Z"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:10:52',
                'updated_at' => '2025-07-26 12:10:52',
            ),
            10 => 
            array (
                'id' => 11,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T12:04:14.000000Z",
"to": "2025-07-26 12:11:05"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:11:05',
                'updated_at' => '2025-07-26 12:11:05',
            ),
            11 => 
            array (
                'id' => 12,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-sun\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:28:59.000000Z",
"to": "2025-07-26 12:17:57"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:17:57',
                'updated_at' => '2025-07-26 12:17:57',
            ),
            12 => 
            array (
                'id' => 13,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-circle-user\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:29:47.000000Z",
"to": "2025-07-26 12:20:15"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:20:15',
                'updated_at' => '2025-07-26 12:20:15',
            ),
            13 => 
            array (
                'id' => 14,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '8',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:22:09',
                'updated_at' => '2025-07-26 12:22:09',
            ),
            14 => 
            array (
                'id' => 15,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:22:38',
                'updated_at' => '2025-07-26 12:22:38',
            ),
            15 => 
            array (
                'id' => 16,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '10',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:23:15',
                'updated_at' => '2025-07-26 12:23:15',
            ),
            16 => 
            array (
                'id' => 17,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '11',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:26:54',
                'updated_at' => '2025-07-26 12:26:54',
            ),
            17 => 
            array (
                'id' => 18,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:27:58',
                'updated_at' => '2025-07-26 12:27:58',
            ),
            18 => 
            array (
                'id' => 19,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => '{
"url": {
"from": "\\/settings\\/role",
"to": "\\/settings\\/roles"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:30:31.000000Z",
"to": "2025-07-26 12:35:27"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:35:27',
                'updated_at' => '2025-07-26 12:35:27',
            ),
            19 => 
            array (
                'id' => 20,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:41:53',
                'updated_at' => '2025-07-26 12:41:53',
            ),
            20 => 
            array (
                'id' => 21,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:42:20',
                'updated_at' => '2025-07-26 12:42:20',
            ),
            21 => 
            array (
                'id' => 22,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:10:47',
                'updated_at' => '2025-07-26 13:10:47',
            ),
            22 => 
            array (
                'id' => 23,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:17:51',
                'updated_at' => '2025-07-26 13:17:51',
            ),
            23 => 
            array (
                'id' => 24,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:18:08',
                'updated_at' => '2025-07-26 13:18:08',
            ),
            24 => 
            array (
                'id' => 25,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:17:51.000000Z",
"to": "2025-07-26 13:28:50"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:28:50',
                'updated_at' => '2025-07-26 13:28:50',
            ),
            25 => 
            array (
                'id' => 26,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:18:08.000000Z",
"to": "2025-07-26 13:29:18"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:29:18',
                'updated_at' => '2025-07-26 13:29:18',
            ),
            26 => 
            array (
                'id' => 27,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:29:31',
                'updated_at' => '2025-07-26 13:29:31',
            ),
            27 => 
            array (
                'id' => 28,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:32:20',
                'updated_at' => '2025-07-26 13:32:20',
            ),
            28 => 
            array (
                'id' => 29,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:37:30',
                'updated_at' => '2025-07-26 13:37:30',
            ),
            29 => 
            array (
                'id' => 30,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:49:34',
                'updated_at' => '2025-07-26 13:49:34',
            ),
            30 => 
            array (
                'id' => 31,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => '{
"parent_id": {
"from": null,
"to": "11"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:49:34.000000Z",
"to": "2025-07-26 13:49:58"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:49:58',
                'updated_at' => '2025-07-26 13:49:58',
            ),
            31 => 
            array (
                'id' => 32,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '14',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:53:54',
                'updated_at' => '2025-07-26 13:53:54',
            ),
            32 => 
            array (
                'id' => 33,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '15',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:54:24',
                'updated_at' => '2025-07-26 13:54:24',
            ),
            33 => 
            array (
                'id' => 34,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:01:29',
                'updated_at' => '2025-07-26 14:01:29',
            ),
            34 => 
            array (
                'id' => 35,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '17',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:07',
                'updated_at' => '2025-07-26 14:21:07',
            ),
            35 => 
            array (
                'id' => 36,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:26',
                'updated_at' => '2025-07-26 14:21:26',
            ),
            36 => 
            array (
                'id' => 37,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => '{
"url": {
"from": "\\/pendaf",
"to": "\\/pendaftaran"
},
"parent_id": {
"from": null,
"to": "4"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:21:26.000000Z",
"to": "2025-07-26 14:21:51"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:51',
                'updated_at' => '2025-07-26 14:21:51',
            ),
            37 => 
            array (
                'id' => 38,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => '{
"url": {
"from": "\\/pendaftaran",
"to": "\\/daftar\\/baru"
},
"parent_id": {
"from": 4,
"to": "18"
},
"updated_at": {
"from": "2025-07-26T14:21:51.000000Z",
"to": "2025-07-26 14:22:38"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:22:38',
                'updated_at' => '2025-07-26 14:22:38',
            ),
            38 => 
            array (
                'id' => 39,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '19',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:24:00',
                'updated_at' => '2025-07-26 14:24:00',
            ),
            39 => 
            array (
                'id' => 40,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '20',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:25:14',
                'updated_at' => '2025-07-26 14:25:14',
            ),
            40 => 
            array (
                'id' => 41,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '21',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:26:58',
                'updated_at' => '2025-07-26 14:26:58',
            ),
            41 => 
            array (
                'id' => 42,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '22',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:27:39',
                'updated_at' => '2025-07-26 14:27:39',
            ),
            42 => 
            array (
                'id' => 43,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '23',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:28:27',
                'updated_at' => '2025-07-26 14:28:27',
            ),
            43 => 
            array (
                'id' => 44,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '23',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-percent\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:28:27.000000Z",
"to": "2025-07-26 14:29:16"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:29:16',
                'updated_at' => '2025-07-26 14:29:16',
            ),
            44 => 
            array (
                'id' => 45,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:30:12',
                'updated_at' => '2025-07-26 14:30:12',
            ),
            45 => 
            array (
                'id' => 46,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '25',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:31:47',
                'updated_at' => '2025-07-26 14:31:47',
            ),
            46 => 
            array (
                'id' => 47,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '26',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:32:42',
                'updated_at' => '2025-07-26 14:32:42',
            ),
            47 => 
            array (
                'id' => 48,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '27',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:33:31',
                'updated_at' => '2025-07-26 14:33:31',
            ),
            48 => 
            array (
                'id' => 49,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:34:11',
                'updated_at' => '2025-07-26 14:34:11',
            ),
            49 => 
            array (
                'id' => 50,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => '{
"url": {
"from": "\\/naik_kelas",
"to": "\\/naik"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:30:12.000000Z",
"to": "2025-07-26 14:40:50"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:40:50',
                'updated_at' => '2025-07-26 14:40:50',
            ),
            50 => 
            array (
                'id' => 51,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '29',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:41:16',
                'updated_at' => '2025-07-26 14:41:16',
            ),
            51 => 
            array (
                'id' => 52,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => '{
"title": {
"from": "Kenaikan Kelas",
"to": "Naik Kelas"
},
"updated_at": {
"from": "2025-07-26T14:40:50.000000Z",
"to": "2025-07-26 14:41:42"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:41:42',
                'updated_at' => '2025-07-26 14:41:42',
            ),
            52 => 
            array (
                'id' => 53,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '30',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:42:14',
                'updated_at' => '2025-07-26 14:42:14',
            ),
            53 => 
            array (
                'id' => 54,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '26',
                'changes' => '{
"title": {
"from": "Pemasukan Umum",
"to": "Pemasukan"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:32:42.000000Z",
"to": "2025-07-26 14:43:24"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:43:24',
                'updated_at' => '2025-07-26 14:43:24',
            ),
            54 => 
            array (
                'id' => 55,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"alamat": {
"from": null,
"to": "Bekasi"
},
"email": {
"from": null,
"to": "armaniyyah@gmail.com"
},
"phone": {
"from": null,
"to": "085161145097"
},
"base_url": {
"from": null,
"to": "http:\\/\\/127.0.0.1:8000\\/"
},
"logo": {
"from": null,
"to": "logo_20250726160307.png"
},
"background": {
"from": null,
"to": "background_20250726160307.jpg"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": null,
"to": "2025-07-26 16:03:07"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:03:07',
                'updated_at' => '2025-07-26 16:03:07',
            ),
            55 => 
            array (
                'id' => 56,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"url": {
"from": "users\\/data",
"to": "\\/users\\/data"
},
"parent_id": {
"from": 3,
"to": null
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T12:22:38.000000Z",
"to": "2025-07-26 16:15:27"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:15:27',
                'updated_at' => '2025-07-26 16:15:27',
            ),
            56 => 
            array (
                'id' => 57,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"parent_id": {
"from": null,
"to": "8"
},
"updated_at": {
"from": "2025-07-26T16:15:27.000000Z",
"to": "2025-07-26 16:16:35"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:16:35',
                'updated_at' => '2025-07-26 16:16:35',
            ),
            57 => 
            array (
                'id' => 58,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"parent_id": {
"from": 8,
"to": "9"
},
"updated_at": {
"from": "2025-07-26T16:16:35.000000Z",
"to": "2025-07-26 16:17:07"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:17:07',
                'updated_at' => '2025-07-26 16:17:07',
            ),
            58 => 
            array (
                'id' => 59,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:45:59',
                'updated_at' => '2025-07-26 16:45:59',
            ),
            59 => 
            array (
                'id' => 60,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"role_id": {
"from": 1,
"to": "2"
},
"updated_at": {
"from": "2025-07-26T08:15:08.000000Z",
"to": "2025-07-26 16:54:14"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:54:14',
                'updated_at' => '2025-07-26 16:54:14',
            ),
            60 => 
            array (
                'id' => 61,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:54:45',
                'updated_at' => '2025-07-26 16:54:45',
            ),
            61 => 
            array (
                'id' => 62,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:55:25',
                'updated_at' => '2025-07-26 16:55:25',
            ),
            62 => 
            array (
                'id' => 63,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:56:41',
                'updated_at' => '2025-07-26 16:56:41',
            ),
            63 => 
            array (
                'id' => 64,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:56:46',
                'updated_at' => '2025-07-26 16:56:46',
            ),
            64 => 
            array (
                'id' => 65,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T13:28:50.000000Z",
"to": "2025-07-26 17:04:24"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:24',
                'updated_at' => '2025-07-26 17:04:24',
            ),
            65 => 
            array (
                'id' => 66,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:45',
                'updated_at' => '2025-07-26 17:04:45',
            ),
            66 => 
            array (
                'id' => 67,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:59',
                'updated_at' => '2025-07-26 17:04:59',
            ),
            67 => 
            array (
                'id' => 68,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:05:10',
                'updated_at' => '2025-07-26 17:05:10',
            ),
            68 => 
            array (
                'id' => 69,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:09:41',
                'updated_at' => '2025-07-26 17:09:41',
            ),
            69 => 
            array (
                'id' => 70,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:22:50',
                'updated_at' => '2025-07-26 17:22:50',
            ),
            70 => 
            array (
                'id' => 71,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:23:47',
                'updated_at' => '2025-07-26 17:23:47',
            ),
            71 => 
            array (
                'id' => 72,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:15:42',
                'updated_at' => '2025-07-27 03:15:42',
            ),
            72 => 
            array (
                'id' => 73,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:13',
                'updated_at' => '2025-07-27 03:16:13',
            ),
            73 => 
            array (
                'id' => 74,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:18',
                'updated_at' => '2025-07-27 03:16:18',
            ),
            74 => 
            array (
                'id' => 75,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:38',
                'updated_at' => '2025-07-27 03:16:38',
            ),
            75 => 
            array (
                'id' => 76,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:53',
                'updated_at' => '2025-07-27 03:16:53',
            ),
            76 => 
            array (
                'id' => 77,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"username": {
"from": "rifqimunawar",
"to": "rifqimunawar"
},
"updated_at": {
"from": "2025-07-27T03:57:25.000000Z",
"to": "2025-07-27 03:57:25"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:57:25',
                'updated_at' => '2025-07-27 03:57:25',
            ),
            77 => 
            array (
                'id' => 78,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:18:19',
                'updated_at' => '2025-07-27 04:18:19',
            ),
            78 => 
            array (
                'id' => 79,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:18:34',
                'updated_at' => '2025-07-27 04:18:34',
            ),
            79 => 
            array (
                'id' => 80,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"img": {
"from": "img_20250727042013.jpg",
"to": "img_20250727042013.jpg"
},
"updated_at": {
"from": "2025-07-27T04:20:13.000000Z",
"to": "2025-07-27 04:20:13"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:20:13',
                'updated_at' => '2025-07-27 04:20:13',
            ),
            80 => 
            array (
                'id' => 81,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"img": {
"from": "profile_rifqimunawar20250727042932.jpg",
"to": "profile_rifqimunawar20250727042932.jpg"
},
"updated_at": {
"from": "2025-07-27T04:29:32.000000Z",
"to": "2025-07-27 04:29:32"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:29:32',
                'updated_at' => '2025-07-27 04:29:32',
            ),
            81 => 
            array (
                'id' => 82,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:42:18',
                'updated_at' => '2025-07-27 04:42:18',
            ),
            82 => 
            array (
                'id' => 83,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"logo": {
"from": "logo_20250726160307.png",
"to": "logo_20250727044610.png"
},
"updated_by": {
"from": "admin",
"to": "rifqimunawar"
},
"updated_at": {
"from": "2025-07-26T16:03:07.000000Z",
"to": "2025-07-27 04:46:10"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:46:10',
                'updated_at' => '2025-07-27 04:46:10',
            ),
            83 => 
            array (
                'id' => 84,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "Armaniyyah",
"to": "ARMANIYYAH"
},
"updated_at": {
"from": "2025-07-27T04:46:10.000000Z",
"to": "2025-07-27 04:56:01"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:56:01',
                'updated_at' => '2025-07-27 04:56:01',
            ),
            84 => 
            array (
                'id' => 85,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:12',
                'updated_at' => '2025-07-27 05:59:12',
            ),
            85 => 
            array (
                'id' => 86,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:18',
                'updated_at' => '2025-07-27 05:59:18',
            ),
            86 => 
            array (
                'id' => 87,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"username": {
"from": "rifqimunawar",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T05:59:18.000000Z",
"to": "2025-07-27 05:59:56"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:56',
                'updated_at' => '2025-07-27 05:59:56',
            ),
            87 => 
            array (
                'id' => 88,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": null,
"to": "Administrator"
},
"email": {
"from": "beatty.joseph@example.com",
"to": "admin@gmail.com"
},
"updated_at": {
"from": "2025-07-26T16:54:14.000000Z",
"to": "2025-07-27 06:00:15"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:00:15',
                'updated_at' => '2025-07-27 06:00:15',
            ),
            88 => 
            array (
                'id' => 89,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:35:40',
                'updated_at' => '2025-07-27 06:35:40',
            ),
            89 => 
            array (
                'id' => 90,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:39:02',
                'updated_at' => '2025-07-27 06:39:02',
            ),
            90 => 
            array (
                'id' => 91,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"nama_jenjang": {
"from": "SD",
"to": "SD Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T06:39:02.000000Z",
"to": "2025-07-27 06:43:32"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:32',
                'updated_at' => '2025-07-27 06:43:32',
            ),
            91 => 
            array (
                'id' => 92,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"nama_jenjang": {
"from": "SD Update",
"to": "SD"
},
"updated_at": {
"from": "2025-07-27T06:43:32.000000Z",
"to": "2025-07-27 06:43:39"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:39',
                'updated_at' => '2025-07-27 06:43:39',
            ),
            92 => 
            array (
                'id' => 93,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "18bd834a-efc9-4265-b74a-ce4331d4a217",
"nama_jenjang": "SD",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-07-27T06:43:43.000000Z",
"created_at": "2025-07-27T06:39:02.000000Z",
"updated_at": "2025-07-27T06:43:43.000000Z"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:43',
                'updated_at' => '2025-07-27 06:43:43',
            ),
            93 => 
            array (
                'id' => 94,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:35',
                'updated_at' => '2025-07-27 06:44:35',
            ),
            94 => 
            array (
                'id' => 95,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '3',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:43',
                'updated_at' => '2025-07-27 06:44:43',
            ),
            95 => 
            array (
                'id' => 96,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '4',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:50',
                'updated_at' => '2025-07-27 06:44:50',
            ),
            96 => 
            array (
                'id' => 97,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah TahunAjar',
                'model_type' => 'Modules\\Master\\Models\\TahunAjar',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:57:05',
                'updated_at' => '2025-07-27 06:57:05',
            ),
            97 => 
            array (
                'id' => 98,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T13:29:18.000000Z",
"to": "2025-07-27 07:38:08"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:38:08',
                'updated_at' => '2025-07-27 07:38:08',
            ),
            98 => 
            array (
                'id' => 99,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:38:30',
                'updated_at' => '2025-07-27 07:38:30',
            ),
            99 => 
            array (
                'id' => 100,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "rifqimunawar",
"to": "admin"
},
"updated_at": {
"from": "2025-07-27T04:56:01.000000Z",
"to": "2025-07-27 07:43:41"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:43:41',
                'updated_at' => '2025-07-27 07:43:41',
            ),
            100 => 
            array (
                'id' => 101,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:45:50',
                'updated_at' => '2025-07-27 07:45:50',
            ),
            101 => 
            array (
                'id' => 102,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:45:55',
                'updated_at' => '2025-07-27 07:45:55',
            ),
            102 => 
            array (
                'id' => 103,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:55:08',
                'updated_at' => '2025-07-27 07:55:08',
            ),
            103 => 
            array (
                'id' => 104,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": "<i class=\\"fa fa-laptop\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "admin",
"deleted_by": "Administrator",
"deleted_at": "2025-07-27T07:55:18.000000Z",
"created_at": "2025-07-25T12:04:14.000000Z",
"updated_at": "2025-07-27T07:55:18.000000Z"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:55:18',
                'updated_at' => '2025-07-27 07:55:18',
            ),
            104 => 
            array (
                'id' => 105,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/menu"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:58:20',
                'updated_at' => '2025-07-27 07:58:20',
            ),
            105 => 
            array (
                'id' => 106,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:03:07',
                'updated_at' => '2025-07-27 08:03:07',
            ),
            106 => 
            array (
                'id' => 107,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:03:53',
                'updated_at' => '2025-07-27 08:03:53',
            ),
            107 => 
            array (
                'id' => 108,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: User Data_/users/data',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:07:33',
                'updated_at' => '2025-07-27 08:07:33',
            ),
            108 => 
            array (
                'id' => 109,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: User Data_/users/data',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:07:39',
                'updated_at' => '2025-07-27 08:07:39',
            ),
            109 => 
            array (
                'id' => 110,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:09:22',
                'updated_at' => '2025-07-27 08:09:22',
            ),
            110 => 
            array (
                'id' => 111,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:30:48',
                'updated_at' => '2025-07-27 10:30:48',
            ),
            111 => 
            array (
                'id' => 112,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Jurusan_/master/jurusan',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/master\\/jurusan"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:05',
                'updated_at' => '2025-07-27 10:31:05',
            ),
            112 => 
            array (
                'id' => 113,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:09',
                'updated_at' => '2025-07-27 10:31:09',
            ),
            113 => 
            array (
                'id' => 114,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:13',
                'updated_at' => '2025-07-27 10:31:13',
            ),
            114 => 
            array (
                'id' => 115,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jurusan',
                'model_type' => 'Modules\\Master\\Models\\Jurusan',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:20',
                'updated_at' => '2025-07-27 10:31:20',
            ),
            115 => 
            array (
                'id' => 116,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jurusan',
                'model_type' => 'Modules\\Master\\Models\\Jurusan',
                'model_id' => '1',
                'changes' => '{
"jurusan": {
"from": "Teknik Informatika",
"to": "Sastra Ekonomi"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:31:20.000000Z",
"to": "2025-07-27 10:31:39"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:39',
                'updated_at' => '2025-07-27 10:31:39',
            ),
            116 => 
            array (
                'id' => 117,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:33:56',
                'updated_at' => '2025-07-27 10:33:56',
            ),
            117 => 
            array (
                'id' => 118,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"url": {
"from": "master\\/rekening",
"to": "\\/master\\/rekening"
},
"parent_id": {
"from": 11,
"to": null
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:01:29.000000Z",
"to": "2025-07-27 10:37:17"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:37:17',
                'updated_at' => '2025-07-27 10:37:17',
            ),
            118 => 
            array (
                'id' => 119,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"parent_id": {
"from": null,
"to": "9"
},
"updated_at": {
"from": "2025-07-27T10:37:17.000000Z",
"to": "2025-07-27 10:38:00"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:38:00',
                'updated_at' => '2025-07-27 10:38:00',
            ),
            119 => 
            array (
                'id' => 120,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:10',
                'updated_at' => '2025-07-27 10:56:10',
            ),
            120 => 
            array (
                'id' => 121,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:30',
                'updated_at' => '2025-07-27 10:56:30',
            ),
            121 => 
            array (
                'id' => 122,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:56:10.000000Z",
"to": "2025-07-27 11:01:09"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:01:09',
                'updated_at' => '2025-07-27 11:01:09',
            ),
            122 => 
            array (
                'id' => 123,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:56:30.000000Z",
"to": "2025-07-27 11:01:41"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:01:41',
                'updated_at' => '2025-07-27 11:01:41',
            ),
            123 => 
            array (
                'id' => 124,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:03:06',
                'updated_at' => '2025-07-27 11:03:06',
            ),
            124 => 
            array (
                'id' => 125,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:04:56',
                'updated_at' => '2025-07-27 11:04:56',
            ),
            125 => 
            array (
                'id' => 126,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => '{
"jenjang_id": {
"from": null,
"to": "2"
},
"updated_at": {
"from": "2025-07-27T11:01:41.000000Z",
"to": "2025-07-27 11:05:04"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:05:04',
                'updated_at' => '2025-07-27 11:05:04',
            ),
            126 => 
            array (
                'id' => 127,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:00',
                'updated_at' => '2025-07-27 11:06:00',
            ),
            127 => 
            array (
                'id' => 128,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:15',
                'updated_at' => '2025-07-27 11:06:15',
            ),
            128 => 
            array (
                'id' => 129,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => '{
"rekening": {
"from": "BRI",
"to": "BRI Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T11:06:15.000000Z",
"to": "2025-07-27 11:06:26"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:26',
                'updated_at' => '2025-07-27 11:06:26',
            ),
            129 => 
            array (
                'id' => 130,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "3453a5fc-ff3f-41e4-917e-88ac77ab9215",
"rekening": "BRI Update",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-07-27T11:06:30.000000Z",
"created_at": "2025-07-27T11:06:15.000000Z",
"updated_at": "2025-07-27T11:06:30.000000Z"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:30',
                'updated_at' => '2025-07-27 11:06:30',
            ),
            130 => 
            array (
                'id' => 131,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 14:33:10',
                'updated_at' => '2025-07-27 14:33:10',
            ),
            131 => 
            array (
                'id' => 132,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '20',
                'changes' => '{
"title": {
"from": "Pindah Masuk",
"to": "Siswa Pindahan"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:25:14.000000Z",
"to": "2025-07-27 14:45:31"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 14:45:31',
                'updated_at' => '2025-07-27 14:45:31',
            ),
            132 => 
            array (
                'id' => 133,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:26:08',
                'updated_at' => '2025-09-12 09:26:08',
            ),
            133 => 
            array (
                'id' => 134,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:28:41',
                'updated_at' => '2025-09-12 09:28:41',
            ),
            134 => 
            array (
                'id' => 135,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:28:46',
                'updated_at' => '2025-09-12 09:28:46',
            ),
            135 => 
            array (
                'id' => 136,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:32:32',
                'updated_at' => '2025-09-12 09:32:32',
            ),
            136 => 
            array (
                'id' => 137,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:51:42',
                'updated_at' => '2025-09-28 05:51:42',
            ),
            137 => 
            array (
                'id' => 138,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Menu Management_/settings/menu',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/menu"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:53:31',
                'updated_at' => '2025-09-28 05:53:31',
            ),
            138 => 
            array (
                'id' => 139,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Role Management_/settings/role',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/role"
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:54:29',
                'updated_at' => '2025-09-28 05:54:29',
            ),
            139 => 
            array (
                'id' => 140,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:54:38',
                'updated_at' => '2025-09-28 05:54:38',
            ),
            140 => 
            array (
                'id' => 141,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:54:43',
                'updated_at' => '2025-09-28 05:54:43',
            ),
            141 => 
            array (
                'id' => 142,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:34:11.000000Z",
"to": "2025-09-28 05:55:42"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:55:42',
                'updated_at' => '2025-09-28 05:55:42',
            ),
            142 => 
            array (
                'id' => 143,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:55:51',
                'updated_at' => '2025-09-28 05:55:51',
            ),
            143 => 
            array (
                'id' => 144,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 05:56:37',
                'updated_at' => '2025-09-28 05:56:37',
            ),
            144 => 
            array (
                'id' => 145,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '27',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "0"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:33:31.000000Z",
"to": "2025-09-28 06:01:43"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:01:43',
                'updated_at' => '2025-09-28 06:01:43',
            ),
            145 => 
            array (
                'id' => 146,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"is_aktif": {
"from": 0,
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:27:58.000000Z",
"to": "2025-09-28 06:04:36"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:04:36',
                'updated_at' => '2025-09-28 06:04:36',
            ),
            146 => 
            array (
                'id' => 147,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"is_aktif": {
"from": 1,
"to": "0"
},
"updated_at": {
"from": "2025-09-28T06:04:36.000000Z",
"to": "2025-09-28 06:04:44"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:04:44',
                'updated_at' => '2025-09-28 06:04:44',
            ),
            147 => 
            array (
                'id' => 148,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '3',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:05:42',
                'updated_at' => '2025-09-28 06:05:42',
            ),
            148 => 
            array (
                'id' => 149,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '3',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:06:11',
                'updated_at' => '2025-09-28 06:06:11',
            ),
            149 => 
            array (
                'id' => 150,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:06:57',
                'updated_at' => '2025-09-28 06:06:57',
            ),
            150 => 
            array (
                'id' => 151,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:07:03',
                'updated_at' => '2025-09-28 06:07:03',
            ),
            151 => 
            array (
                'id' => 152,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:07:41',
                'updated_at' => '2025-09-28 06:07:41',
            ),
            152 => 
            array (
                'id' => 153,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:07:55',
                'updated_at' => '2025-09-28 06:07:55',
            ),
            153 => 
            array (
                'id' => 154,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:08:16',
                'updated_at' => '2025-09-28 06:08:16',
            ),
            154 => 
            array (
                'id' => 155,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:10:37',
                'updated_at' => '2025-09-28 06:10:37',
            ),
            155 => 
            array (
                'id' => 156,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:10:54',
                'updated_at' => '2025-09-28 06:10:54',
            ),
            156 => 
            array (
                'id' => 157,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:13:05',
                'updated_at' => '2025-09-28 06:13:05',
            ),
            157 => 
            array (
                'id' => 158,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:15:15',
                'updated_at' => '2025-09-28 06:15:15',
            ),
            158 => 
            array (
                'id' => 159,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "ARMANIYYAH",
"to": "RESTU GACOR"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T07:43:41.000000Z",
"to": "2025-09-28 06:39:02"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:39:02',
                'updated_at' => '2025-09-28 06:39:02',
            ),
            159 => 
            array (
                'id' => 160,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "RESTU GACOR",
"to": "RESTUGACOR"
},
"updated_at": {
"from": "2025-09-28T06:39:02.000000Z",
"to": "2025-09-28 06:39:13"
}
}',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:39:13',
                'updated_at' => '2025-09-28 06:39:13',
            ),
            160 => 
            array (
                'id' => 161,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:39:19',
                'updated_at' => '2025-09-28 06:39:19',
            ),
            161 => 
            array (
                'id' => 162,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 06:39:36',
                'updated_at' => '2025-09-28 06:39:36',
            ),
            162 => 
            array (
                'id' => 163,
                'user_id' => 3,
                'username' => 'restu',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 07:35:21',
                'updated_at' => '2025-09-28 07:35:21',
            ),
            163 => 
            array (
                'id' => 164,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 08:17:46',
                'updated_at' => '2025-09-28 08:17:46',
            ),
            164 => 
            array (
                'id' => 165,
                'user_id' => 4,
                'username' => 'deqimi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 11:25:56',
                'updated_at' => '2025-09-28 11:25:56',
            ),
            165 => 
            array (
                'id' => 166,
                'user_id' => 5,
                'username' => 'figigi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 11:27:27',
                'updated_at' => '2025-09-28 11:27:27',
            ),
            166 => 
            array (
                'id' => 167,
                'user_id' => 6,
                'username' => 'rifqimunawar',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 11:35:13',
                'updated_at' => '2025-09-28 11:35:13',
            ),
            167 => 
            array (
                'id' => 168,
                'user_id' => 7,
                'username' => 'dekagikev',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:14:15',
                'updated_at' => '2025-09-28 12:14:15',
            ),
            168 => 
            array (
                'id' => 169,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:19:29',
                'updated_at' => '2025-09-28 12:19:29',
            ),
            169 => 
            array (
                'id' => 170,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:19:59',
                'updated_at' => '2025-09-28 12:19:59',
            ),
            170 => 
            array (
                'id' => 171,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:21:46',
                'updated_at' => '2025-09-28 12:21:46',
            ),
            171 => 
            array (
                'id' => 172,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:21:51',
                'updated_at' => '2025-09-28 12:21:51',
            ),
            172 => 
            array (
                'id' => 173,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:22:53',
                'updated_at' => '2025-09-28 12:22:53',
            ),
            173 => 
            array (
                'id' => 174,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 12:22:58',
                'updated_at' => '2025-09-28 12:22:58',
            ),
            174 => 
            array (
                'id' => 175,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 13:01:47',
                'updated_at' => '2025-09-28 13:01:47',
            ),
            175 => 
            array (
                'id' => 176,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 13:01:57',
                'updated_at' => '2025-09-28 13:01:57',
            ),
            176 => 
            array (
                'id' => 177,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 13:41:41',
                'updated_at' => '2025-09-28 13:41:41',
            ),
            177 => 
            array (
                'id' => 178,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 13:41:49',
                'updated_at' => '2025-09-28 13:41:49',
            ),
            178 => 
            array (
                'id' => 179,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 13:42:50',
                'updated_at' => '2025-09-28 13:42:50',
            ),
            179 => 
            array (
                'id' => 180,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 13:57:22',
                'updated_at' => '2025-09-28 13:57:22',
            ),
            180 => 
            array (
                'id' => 181,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 14:37:35',
                'updated_at' => '2025-09-28 14:37:35',
            ),
            181 => 
            array (
                'id' => 182,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Deposit',
                'model_type' => 'Modules\\Main\\Models\\Deposit',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 14:38:59',
                'updated_at' => '2025-09-28 14:38:59',
            ),
            182 => 
            array (
                'id' => 183,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 14:48:27',
                'updated_at' => '2025-09-28 14:48:27',
            ),
            183 => 
            array (
                'id' => 184,
                'user_id' => 6,
                'username' => 'rifqimunawar',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 14:48:42',
                'updated_at' => '2025-09-28 14:48:42',
            ),
            184 => 
            array (
                'id' => 185,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 15:19:18',
                'updated_at' => '2025-09-28 15:19:18',
            ),
            185 => 
            array (
                'id' => 186,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 15:36:00',
                'updated_at' => '2025-09-28 15:36:00',
            ),
            186 => 
            array (
                'id' => 187,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 15:36:24',
                'updated_at' => '2025-09-28 15:36:24',
            ),
            187 => 
            array (
                'id' => 188,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 15:36:45',
                'updated_at' => '2025-09-28 15:36:45',
            ),
            188 => 
            array (
                'id' => 189,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Tambah Deposit',
                'model_type' => 'Modules\\Main\\Models\\Deposit',
                'model_id' => '1',
                'changes' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-28 15:37:10',
                'updated_at' => '2025-09-28 15:37:10',
            ),
        ));
        
        
    }
}