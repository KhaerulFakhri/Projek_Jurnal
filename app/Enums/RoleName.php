<?php

namespace App\Enums;

enum RoleName: string
{
    case Administrasi = 'administrasi';
    case BranchManager = 'branch_manager';
    case Nasabah = 'nasabah';

    public function label(): string
    {
        return match ($this) {
            self::Administrasi => 'Administrasi',
            self::BranchManager => 'Branch Manager',
            self::Nasabah => 'Nasabah',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Administrasi => 'admin.dashboard',
            self::BranchManager => 'branch-manager.dashboard',
            self::Nasabah => 'nasabah.dashboard',
        };
    }
}
