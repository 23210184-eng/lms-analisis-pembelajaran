<?php

namespace App\Enums;

enum UserRole: string
{
    case Dosen = 'dosen';
    case Mahasiswa = 'mahasiswa';

    /**
     * Nama peran dalam bahasa Indonesia untuk ditampilkan ke pengguna.
     */
    public function label(): string
    {
        return match ($this) {
            self::Dosen => 'Dosen',
            self::Mahasiswa => 'Mahasiswa',
        };
    }
}
