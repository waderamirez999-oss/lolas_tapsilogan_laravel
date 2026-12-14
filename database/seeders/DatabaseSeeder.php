<?php

namespace Database\Seeders;

use App\Models\Dish;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dishes = [
            ['Tapsilog', 'Beef tapa, garlic rice, fried egg', 150, 'Silog', false],
            ['Longsilog', 'Sweet longganisa, garlic rice, egg', 130, 'Silog', false],
            ['Tosilog', 'Sweet tocino, garlic rice, egg', 130, 'Silog', false],
            ['Bangsilog', 'Fried bangus, garlic rice, egg', 140, 'Silog', false],
            ['Porksilog', 'Pork chop, garlic rice, egg', 145, 'Silog', false],
            ['Sisig', 'Sizzling pork sisig with egg', 160, 'Sizzling', true],
            ['Dinuguan', 'Pork blood stew with puto', 120, 'Ulam', false],
            ['Halo-Halo', 'Classic Filipino dessert', 90, 'Dessert', false],
            ['Kare-Kare', 'Oxtail peanut stew with bagoong', 280, 'Ulam', false],
            ['Bicol Express', 'Spicy coconut pork stew', 180, 'Ulam', true],
            ['Pancit Bilao', 'Pancit canton tray, serves 8-10', 850, 'Bilao Trays', false],
            ['Lumpia Bilao', 'Lumpia Shanghai tray, 50 pcs', 600, 'Bilao Trays', false],
        ];

        foreach ($dishes as [$name, $desc, $price, $cat, $spicy]) {
            Dish::updateOrCreate(
                ['name' => $name],
                ['description' => $desc, 'price' => $price, 'category' => $cat, 'spicy' => $spicy]
            );
        }

        // Default admin account. CHANGE THIS PASSWORD before going live.
        $admin = User::firstOrNew(['email' => 'admin@lolas.test']);
        $admin->forceFill([
            'name' => 'Chef Admin',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ])->save();
    }
}
