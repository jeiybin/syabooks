<?php

namespace App\Console\Commands\Admin;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:grant {email : Email address of the registered account to promote}')]
#[Description('Grant administrator access to an existing account')]
class GrantAdminRole extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('Akun tidak ditemukan. Daftarkan akun terlebih dahulu.');

            return self::FAILURE;
        }

        if ($user->role === 'admin') {
            $this->info('Akun tersebut sudah memiliki akses administrator.');

            return self::SUCCESS;
        }

        if (! $this->confirm("Berikan akses admin ke {$user->email}?", false)) {
            $this->info('Tidak ada perubahan.');

            return self::SUCCESS;
        }

        $user->forceFill(['role' => 'admin'])->save();
        $this->info("Akses admin berhasil diberikan ke {$user->email}.");

        return self::SUCCESS;
    }
}
