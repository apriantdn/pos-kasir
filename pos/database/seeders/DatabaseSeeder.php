<?php

namespace Database\Seeders;

use App\Models\{Category, Product, Sale, StockMovement, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name' => 'Administrator', 'email' => 'admin@pos.test', 'password' => Hash::make('password'), 'role' => 'admin']);
        $kasir = User::create(['name' => 'Kasir Toko', 'email' => 'kasir@pos.test', 'password' => Hash::make('password'), 'role' => 'kasir']);

        $catalog = [
            'Makanan' => [
                ['MKN001', 'Nasi Goreng Spesial', 25000, 30, 'porsi'],
                ['MKN002', 'Mie Goreng', 20000, 30, 'porsi'],
                ['MKN003', 'Ayam Geprek', 22000, 25, 'porsi'],
                ['MKN004', 'Roti Bakar Coklat', 15000, 20, 'porsi'],
            ],
            'Minuman' => [
                ['MNM001', 'Kopi Susu', 18000, 50, 'gelas'],
                ['MNM002', 'Es Teh Manis', 6000, 60, 'gelas'],
                ['MNM003', 'Jus Alpukat', 20000, 25, 'gelas'],
                ['MNM004', 'Air Mineral 600ml', 4000, 80, 'botol'],
                ['MNM005', 'Matcha Latte', 22000, 4, 'gelas'],
            ],
            'Snack' => [
                ['SNK001', 'Keripik Singkong', 8000, 40, 'bungkus'],
                ['SNK002', 'Coklat Batang', 12000, 35, 'pcs'],
                ['SNK003', 'Wafer Vanila', 5000, 3, 'pcs'],
            ],
            'Kebutuhan Rumah' => [
                ['KBR001', 'Sabun Cuci Piring', 14000, 20, 'pcs'],
                ['KBR002', 'Tisu Gulung', 9000, 30, 'roll'],
                ['KBR003', 'Gula Pasir 1kg', 17000, 15, 'kg'],
            ],
        ];

        foreach ($catalog as $catName => $items) {
            $cat = Category::create(['name' => $catName]);
            foreach ($items as [$code, $name, $price, $stock, $unit]) {
                $p = Product::create(['category_id' => $cat->id, 'code' => $code, 'name' => $name, 'price' => $price, 'stock' => $stock, 'min_stock' => 5, 'unit' => $unit]);
                StockMovement::create(['product_id' => $p->id, 'user_id' => $admin->id, 'type' => 'in', 'qty' => $stock, 'stock_after' => $stock, 'note' => 'Stok awal']);
            }
        }

        // Data transaksi contoh 7 hari terakhir (agar grafik dashboard & laporan terisi)
        $products = Product::all();
        for ($d = 6; $d >= 0; $d--) {
            $count = rand(3, 6);
            for ($i = 1; $i <= $count; $i++) {
                $date = now()->subDays($d)->setTime(rand(8, 20), rand(0, 59));
                $rows = [];
                $subtotal = 0;
                foreach ($products->random(rand(1, 4)) as $p) {
                    $q = rand(1, 3);
                    $rows[] = ['product_id' => $p->id, 'product_name' => $p->name, 'price' => $p->price, 'qty' => $q, 'subtotal' => $p->price * $q];
                    $subtotal += $p->price * $q;
                }
                $method = collect(['cash', 'qris', 'transfer'])->random();
                $paid = $method === 'cash' ? (int) (ceil($subtotal / 10000) * 10000) : $subtotal;
                $sale = Sale::create([
                    'invoice_no' => 'INV' . $date->format('ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'user_id' => $kasir->id, 'subtotal' => $subtotal, 'discount' => 0, 'total' => $subtotal,
                    'paid' => $paid, 'change_amount' => $paid - $subtotal, 'payment_method' => $method,
                    'created_at' => $date, 'updated_at' => $date,
                ]);
                $sale->items()->createMany($rows);
            }
        }
    }
}
