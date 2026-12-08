<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insert([
            'id'           => 1,
            'username'     => 'admin',
            'password'     => password_hash('password', PASSWORD_BCRYPT, ['cost' => 12]),
            'fname'        => 'System',
            'mname'        => '',
            'lname'        => 'Administrator',
            'position'     => 'Administrator',
            'email'        => 'admin@example.com',
            'role_id'      => 1,
            'status_id'    => 1,
            'created_by'   => 0,
            'date_created' => date('Y-m-d H:i:s'),
        ]);
    }
}
