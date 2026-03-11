<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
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
        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@webkantin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        
        echo "✓ Admin created: admin@webkantin.com / password\n";
        
        // Create Seller 1 - Gacoan Bude
        $sellerGacoan = User::create([
            'name' => 'Seller Gacoan',
            'email' => 'gacoan@webkantin.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);
        
        echo "✓ Seller created: gacoan@webkantin.com / password\n";
        
        // Create Seller 2 - Es Budeh
        $sellerEsBudeh = User::create([
            'name' => 'Seller Es Budeh',
            'email' => 'esbudeh@webkantin.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);
        
        echo "✓ Seller created: esbudeh@webkantin.com / password\n";
        
        // Create Buyer
        $buyer = User::create([
            'name' => 'Buyer Test',
            'email' => 'buyer@webkantin.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'balance' => 100000, // Initial balance for testing
        ]);
        
        echo "✓ Buyer created: buyer@webkantin.com / password (Balance: Rp 100.000)\n";
        
        // Create Store 1: Gacoan Bude
        $storeGacoan = Store::create([
            'seller_id' => $sellerGacoan->id,
            'name' => 'Gacoan Bude',
            'address' => 'Jl. Merdeka No. 123, Jakarta',
            'is_active' => true,
        ]);
        
        echo "✓ Store created: Gacoan Bude\n";
        
        // Products for Gacoan Bude
        $productsGacoan = [
            ['name' => 'Mie Gacoan Level 0', 'price' => 12000, 'stock' => 50],
            ['name' => 'Mie Gacoan Level 5', 'price' => 12000, 'stock' => 45],
            ['name' => 'Mie Gacoan Level 10', 'price' => 12000, 'stock' => 40],
            ['name' => 'Dimsum Ayam', 'price' => 10000, 'stock' => 30],
            ['name' => 'Dimsum Udang', 'price' => 12000, 'stock' => 25],
            ['name' => 'Es Teh Manis', 'price' => 5000, 'stock' => 100],
            ['name' => 'Es Jeruk', 'price' => 7000, 'stock' => 80],
        ];
        
        foreach ($productsGacoan as $product) {
            Product::create(array_merge($product, [
                'store_id' => $storeGacoan->id,
                'is_active' => true,
            ]));
        }
        
        echo "✓ Added " . count($productsGacoan) . " products to Gacoan Bude\n";
        
        // Create Store 2: Es Budeh
        $storeBudeh = Store::create([
            'seller_id' => $sellerEsBudeh->id,
            'name' => 'Es Budeh',
            'address' => 'Jl. Sudirman No. 456, Jakarta',
            'is_active' => true,
        ]);
        
        echo "✓ Store created: Es Budeh\n";
        
        // Products for Es Budeh
        $productsBudeh = [
            ['name' => 'Es Campur Budeh', 'price' => 15000, 'stock' => 30],
            ['name' => 'Es Teler Original', 'price' => 18000, 'stock' => 25],
            ['name' => 'Es Kelapa Muda', 'price' => 12000, 'stock' => 40],
            ['name' => 'Es Cincau Hijau', 'price' => 10000, 'stock' => 35],
            ['name' => 'Es Buah Segar', 'price' => 20000, 'stock' => 20],
            ['name' => 'Jus Alpukat', 'price' => 15000, 'stock' => 30],
            ['name' => 'Jus Mangga', 'price' => 15000, 'stock' => 30],
            ['name' => 'Jus Jeruk', 'price' => 12000, 'stock' => 40],
        ];
        
        foreach ($productsBudeh as $product) {
            Product::create(array_merge($product, [
                'store_id' => $storeBudeh->id,
                'is_active' => true,
            ]));
        }
        
        echo "✓ Added " . count($productsBudeh) . " products to Es Budeh\n";
        
        echo "\n";
        echo "========================================\n";
        echo "Seeding completed successfully!\n";
        echo "========================================\n";
        echo "Login credentials:\n";
        echo "- Admin: admin@webkantin.com / password\n";
        echo "- Seller Gacoan: gacoan@webkantin.com / password\n";
        echo "- Seller Es Budeh: esbudeh@webkantin.com / password\n";
        echo "- Buyer: buyer@webkantin.com / password (Balance: Rp 100.000)\n";
        echo "========================================\n";
    }
}

