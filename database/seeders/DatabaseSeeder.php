<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nama_role' => 'administrasi', 'label' => 'Administrasi'],
            ['nama_role' => 'branch_manager', 'label' => 'Branch Manager'],
            ['nama_role' => 'nasabah', 'label' => 'Nasabah'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['nama_role' => $role['nama_role']], $role);
        }

        $adminRoleId = Role::where('nama_role', 'administrasi')->value('id');
        $bmRoleId = Role::where('nama_role', 'branch_manager')->value('id');
        $nasabahRoleId = Role::where('nama_role', 'nasabah')->value('id');

        User::updateOrCreate(
            ['email' => 'admin@bsi.local'],
            [
                'name' => 'Admin BSI',
                'password' => Hash::make('password'),
                'role_id' => $adminRoleId,
                'status' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'administrasi@gmail.com'],
            [
                'name' => 'Administrasi',
                'password' => Hash::make('administrasi123'),
                'role_id' => $adminRoleId,
                'status' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'bm@bsi.local'],
            [
                'name' => 'Branch Manager',
                'password' => Hash::make('password'),
                'role_id' => $bmRoleId,
                'status' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'branchmanager@gmail.com'],
            [
                'name' => 'Branch Manager',
                'password' => Hash::make('branchmanager123'),
                'role_id' => $bmRoleId,
                'status' => 'aktif',
            ]
        );

        $nasabahAccounts = [
            ['nasabah@bsi.local', 'Nasabah Demo', 'password', '3201010101900001', '0812987654321'],
            ['siti@bsi.local', 'Siti Rahmawati', 'password', '3273014102900002', '081234567890'],
            ['budi@bsi.local', 'Budi Santoso', 'password', '3171021212920003', '0856111222333'],
        ];

        foreach ($nasabahAccounts as [$email, $name, $pass, $nik, $noHp]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make($pass),
                    'role_id' => $nasabahRoleId,
                    'status' => 'aktif',
                    'nik' => $nik,
                    'no_hp' => $noHp,
                ]
            );
        }
    }
}
