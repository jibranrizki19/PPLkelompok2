<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DonationDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $owner = User::firstOrNew(['email' => 'pemilik-hibah@bookswapping.test']);
        if (! $owner->exists) {
            $owner->forceFill([
                'name' => 'Pemilik Buku Demo',
                'password' => Hash::make('hibah-demo-2026'),
                'role' => UserRole::Student,
            ])->save();
        }

        Book::firstOrCreate([
            'user_id' => $owner->id,
            'judul' => 'Dasar Pemrograman',
            'tipe_penawaran' => 'hibah',
        ]);
    }
}
