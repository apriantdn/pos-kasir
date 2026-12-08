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
            'Beras & Tepung' => [
                ['BRS001', 'Beras Premium 5kg', 72000, 30, 'karung'],
                ['BRS002', 'Beras Medium (per kg)', 13500, 100, 'kg'],
                ['BRS003', 'Tepung Terigu 1kg', 13000, 40, 'kg'],
                ['BRS004', 'Gula Pasir 1kg', 17000, 50, 'kg'],
            ],
            'Minyak & Bumbu' => [
                ['MYK001', 'Minyak Goreng 1 Liter', 18000, 60, 'pouch'],
                ['MYK002', 'Minyak Goreng 2 Liter', 35000, 25, 'pouch'],
                ['BMB001', 'Garam Dapur 250g', 3500, 50, 'bungkus'],
                ['BMB002', 'Kecap Manis 135ml', 8000, 35, 'botol'],
                ['BMB003', 'Bawang Merah (per 1/4 kg)', 14000, 4, 'pack'],
            ],
            'Mie, Telur & Kaleng' => [
                ['MIE001', 'Mie Instan Goreng', 3500, 120, 'bungkus'],
                ['MIE002', 'Mie Instan Kuah', 3300, 120, 'bungkus'],
                ['TLR001', 'Telur Ayam (per kg)', 29000, 30, 'kg'],
                ['KLG001', 'Sarden Kaleng 155g', 11000, 3, 'kaleng'],
            ],
            'Minuman' => [
                ['MNM001', 'Teh Celup 25 pcs', 6500, 40, 'kotak'],
                ['MNM002', 'Kopi Sachet', 1500, 200, 'sachet'],
                ['MNM003', 'Susu Kental Manis', 12000, 30, 'kaleng'],
                ['MNM004', 'Air Mineral 600ml', 4000, 80, 'botol'],
            ],
            'Kebutuhan Rumah' => [
                ['KBR001', 'Sabun Cuci Piring 400ml', 14000, 25, 'pcs'],
                ['KBR002', 'Deterjen Bubuk 800g', 22000, 20, 'pcs'],
                ['KBR003', 'Sabun Mandi Batang', 4000, 45, 'pcs'],
                ['KBR004', 'Tisu Gulung', 9000, 30, 'roll'],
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