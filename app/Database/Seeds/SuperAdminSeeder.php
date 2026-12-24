<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
       $userName = 'superadmin';

        $exists = $this->db->table('users')
            ->where('UserName', $userName)
            ->get()
            ->getRowArray();

        if ($exists) {
            return;
        }

        $this->db->table('users')->insert([
            'UserName'     => $userName,
            'PassWord'     => password_hash('SuperAdmin@123', PASSWORD_DEFAULT),
            'Role'         => 'admin',
            'IsSuperAdmin' => 1,
            'Status'       => 'active',
        ]);
    }
}
