<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@lazhopee.com',
            'password' => bcrypt('password'),
        ]);

        // Seed Products
        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation and long battery life.',
                'price' => 79.99,
                'stock' => 50,
                'category' => 'Electronics',
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500',
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Feature-packed smartwatch with fitness tracking and notification support.',
                'price' => 199.99,
                'stock' => 30,
                'category' => 'Electronics',
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500',
            ],
            [
                'name' => 'Coffee Maker',
                'description' => 'Programmable coffee maker with thermal carafe and auto-brew feature.',
                'price' => 49.99,
                'stock' => 25,
                'category' => 'Home & Kitchen',
                'image_url' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?w=500',
            ],
            [
                'name' => 'Yoga Mat',
                'description' => 'Premium non-slip yoga mat with extra cushioning for comfort.',
                'price' => 29.99,
                'stock' => 100,
                'category' => 'Sports & Fitness',
                'image_url' => 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=500',
            ],
            [
                'name' => 'Backpack',
                'description' => 'Durable laptop backpack with multiple compartments and USB charging port.',
                'price' => 39.99,
                'stock' => 75,
                'category' => 'Bags & Accessories',
                'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500',
            ],
            [
                'name' => 'Desk Lamp',
                'description' => 'LED desk lamp with adjustable brightness and color temperature.',
                'price' => 34.99,
                'stock' => 40,
                'category' => 'Home & Office',
                'image_url' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500',
            ],
            [
                'name' => 'Water Bottle',
                'description' => 'Insulated stainless steel water bottle that keeps drinks cold for 24 hours.',
                'price' => 24.99,
                'stock' => 150,
                'category' => 'Sports & Fitness',
                'image_url' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=500',
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker with 360-degree sound.',
                'price' => 59.99,
                'stock' => 60,
                'category' => 'Electronics',
                'image_url' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Seed Customers
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+1234567890',
                'address' => '123 Main Street',
                'city' => 'New York',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '+1234567891',
                'address' => '456 Oak Avenue',
                'city' => 'Los Angeles',
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike@example.com',
                'phone' => '+1234567892',
                'address' => '789 Pine Road',
                'city' => 'Chicago',
            ],
            [
                'name' => 'Sarah Williams',
                'email' => 'sarah@example.com',
                'phone' => '+1234567893',
                'address' => '321 Elm Street',
                'city' => 'Houston',
            ],
            [
                'name' => 'David Brown',
                'email' => 'david@example.com',
                'phone' => '+1234567894',
                'address' => '654 Maple Drive',
                'city' => 'Phoenix',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Seed Orders
        $orders = [
            [
                'customer_id' => 1,
                'product_id' => 1,
                'quantity' => 2,
                'total_price' => 159.98,
                'status' => 'completed',
            ],
            [
                'customer_id' => 2,
                'product_id' => 2,
                'quantity' => 1,
                'total_price' => 199.99,
                'status' => 'processing',
            ],
            [
                'customer_id' => 3,
                'product_id' => 4,
                'quantity' => 3,
                'total_price' => 89.97,
                'status' => 'pending',
            ],
            [
                'customer_id' => 4,
                'product_id' => 7,
                'quantity' => 2,
                'total_price' => 49.98,
                'status' => 'completed',
            ],
            [
                'customer_id' => 5,
                'product_id' => 8,
                'quantity' => 1,
                'total_price' => 59.99,
                'status' => 'processing',
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}