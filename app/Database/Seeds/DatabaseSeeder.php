<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Users
        $users = [
            [
                'full_name'  => 'Administrator',
                'email'      => 'admin@ecommerce.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'full_name'  => 'Kasir Utama',
                'email'      => 'kasir@ecommerce.com',
                'password'   => password_hash('kasir123', PASSWORD_DEFAULT),
                'role'       => 'kasir',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'full_name'  => 'Pelanggan Setia',
                'email'      => 'customer@ecommerce.com',
                'password'   => password_hash('customer123', PASSWORD_DEFAULT),
                'role'       => 'customer',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('users')->insertBatch($users);

        // 2. Categories
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Produk elektronik', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Pakaian', 'slug' => 'pakaian', 'description' => 'Pakaian pria dan wanita', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Aksesoris gadget', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('categories')->insertBatch($categories);

        // 3. Products
        $products = [
            [
                'category_id' => 1,
                'name'        => 'Laptop Pro 15',
                'slug'        => 'laptop-pro-15',
                'description' => 'Laptop bertenaga.',
                'price'       => 15000000,
                'stock'       => 10,
                'image'       => 'laptop-pro-15.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 1,
                'name'        => 'Smartphone XYZ',
                'slug'        => 'smartphone-xyz',
                'description' => 'Smartphone dengan layar 6.5 inch.',
                'price'       => 4500000,
                'stock'       => 20,
                'image'       => 'smartphone-xyz.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 2,
                'name'        => 'Kaos Polos Premium',
                'slug'        => 'kaos-polos-premium',
                'description' => 'Kaos polos katun tebal.',
                'price'       => 85000,
                'stock'       => 50,
                'image'       => 'kaos-polos.jpg',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('products')->insertBatch($products);
    }
}
