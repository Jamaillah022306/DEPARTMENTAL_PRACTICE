<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\RiceItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@rice.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password123'),
            ]
        );

        // ── Sample Rice Items ────────────────────────────────────────────
        $items = [
            [
                'name'           => 'Jasmine Rice',
                'price_per_kg'   => 55.00,
                'stock_quantity' => 200,
                'description'    => 'Fragrant long-grain jasmine rice from Thailand.',
            ],
            [
                'name'           => 'Brown Rice',
                'price_per_kg'   => 60.00,
                'stock_quantity' => 150,
                'description'    => 'Whole grain brown rice, high in fiber.',
            ],
            [
                'name'           => 'Dinorado Rice',
                'price_per_kg'   => 65.00,
                'stock_quantity' => 100,
                'description'    => 'Premium soft and sweet Philippine rice variety.',
            ],
            [
                'name'           => 'Sinandomeng Rice',
                'price_per_kg'   => 50.00,
                'stock_quantity' => 300,
                'description'    => 'Popular everyday rice variety in the Philippines.',
            ],
        ];

        foreach ($items as $item) {
            RiceItem::firstOrCreate(['name' => $item['name']], $item);
        }

        $this->command->info('✅ Seeded: admin@rice.com / password123 and 4 rice items.');
    }
}
