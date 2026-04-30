<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create vendors
        $vendor1 = Vendor::create([
            'name' => 'Fresh Produce Co.',
            'email' => 'vendor1@example.com',
            'phone' => '0123456789',
            'address' => '123 Market St',
            'city' => 'Dhaka',
            'tax_id' => 'TAX001',
            'commission_rate' => 5.00,
            'is_active' => true,
        ]);

        $vendor2 = Vendor::create([
            'name' => 'Premium Goods Ltd.',
            'email' => 'vendor2@example.com',
            'phone' => '0187654321',
            'address' => '456 Commerce Ave',
            'city' => 'Chittagong',
            'tax_id' => 'TAX002',
            'commission_rate' => 7.50,
            'is_active' => true,
        ]);

        // Create categories
        Category::create([
            'name' => 'Vegetables',
            'slug' => 'vegetables',
            'description' => 'Fresh vegetables from local farms',
        ]);

        Category::create([
            'name' => 'Fruits',
            'slug' => 'fruits',
            'description' => 'Imported and local fruits',
        ]);

        Category::create([
            'name' => 'Dairy',
            'slug' => 'dairy',
            'description' => 'Dairy products and milk',
        ]);

        // Create products
        Product::create([
            'name' => 'Tomato', 'sku' => 'PROD-001', 'category_id' => 1, 'vendor_id' => $vendor1->id,
            'price' => 50.00, 'stock_quantity' => 100, 'min_stock_level' => 20,
        ]);

        Product::create([
            'name' => 'Potato', 'sku' => 'PROD-002', 'category_id' => 1, 'vendor_id' => $vendor1->id,
            'price' => 40.00, 'stock_quantity' => 150, 'min_stock_level' => 30,
        ]);

        Product::create([
            'name' => 'Apple', 'sku' => 'PROD-003', 'category_id' => 2, 'vendor_id' => $vendor2->id,
            'price' => 120.00, 'stock_quantity' => 80, 'min_stock_level' => 20,
        ]);

        // Create users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Employee One',
            'email' => 'employee1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'employee',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Vendor User',
            'email' => 'vendor@example.com',
            'password' => Hash::make('password123'),
            'role' => 'vendor',
            'vendor_id' => $vendor1->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Customer One',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);
    }
}
