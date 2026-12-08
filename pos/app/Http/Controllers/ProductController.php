<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        $products = Product::with('category')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%")))
            ->when($r->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($r->stock === 'low', fn ($q) => $q->whereColumn('stock', '<=', 'min_stock'))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    private function rules(?Product $p = null): array
    {
        return [
            'code'        => ['required', 'string', 'max:50', Rule::unique('products', 'code')->ignore($p?->id)],
            'name'        => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'unit'        => 'required|string|max:20',
        ];
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules() + ['stock' => 'required|integer|min:0']);
        $data['is_active'] = $r->boolean('is_active');

        DB::transaction(function () use ($data) {
            $p = Product::create($data);
            if ($p->stock > 0) {
                StockMovement::create(['product_id' => $p->id, 'user_id' => auth()->id(), 'type' => 'in', 'qty' => $p->stock, 'stock_after' => $p->stock, 'note' => 'Stok awal']);
            }
        });

        return back()->with('success', 'Produk ditambahkan.');
    }

    public function update(Request $r, Product $product)
    {
        $data = $r->validate($this->rules($product)); // stok diubah lewat menu Stok
        $data['is_active'] = $r->boolean('is_active');
        $product->update($data);
        return back()->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // riwayat transaksi tetap aman (nama produk disimpan di sale_items)
        return back()->with('success', 'Produk dihapus.');
    }
}
