<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

#[Signature('lms:create-lecturer {name : Nama lengkap dosen} {email : Alamat email dosen}')]
#[Description('Membuat akun dosen dengan password acak atau yang diminta secara interaktif')]
class CreateLecturerCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = trim((string) $this->argument('name'));
        $email = strtolower(trim((string) $this->argument('email')));

        if ($name === '') {
            $this->error('Nama dosen tidak boleh kosong.');

            return self::FAILURE;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Alamat email dosen tidak valid.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error("Email {$email} sudah terdaftar. Akun dosen tidak dibuat.");

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password akun dosen (kosongkan untuk membuat otomatis)');

        if ($password === '') {
            $password = Str::password(16);

            $this->line("Password akun: {$password}");
            $this->line('Simpan password ini dan sampaikan kepada dosen yang bersangkutan.');
        } else {
            $validator = Validator::make(
                ['password' => $password],
                ['password' => [Password::defaults()]],
                ['password.min' => 'Kata sandi dosen minimal 8 karakter.'],
            );

            if ($validator->fails()) {
                $this->error($validator->errors()->first('password') ?? 'Kata sandi dosen tidak memenuhi kebijakan keamanan.');

                return self::FAILURE;
            }
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => UserRole::Dosen->value,
        ]);

        event(new Registered($user));

        $this->info("Akun dosen untuk {$name} ({$email}) berhasil dibuat.");
        $this->line('Akun menunggu verifikasi email seperti pendaftaran biasa.');

        return self::SUCCESS;
    }
}
