<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ၁။ ပစ္စည်းစာရင်း ကိုင်မယ့် Admin အကောင့်
        User::factory()->create([
            'name' => 'Store Manager',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // 👈 ရာထူးက Admin
        ]);

        // ၂။ ကောင်တာထိုင်မယ့် Cashier အကောင့်
        User::factory()->create([
            'name' => 'Cashier Aye Aye',
            'email' => 'cashier@gmail.com',
            'password' => Hash::make('cashier123'),
            'role' => 'cashier', // 👈 ရာထူးက Cashier
        ]);
    }
}
