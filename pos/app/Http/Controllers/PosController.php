<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product, Sale, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->orderBy('name')
            ->get(['id', 'category_id', 'code', 'name', 'price', 'stock', 'min_stock', 'unit']);

        return view('pos.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function checkout(Request $r)
    {
        $r->validate([
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|integer|exists:products,id',
            'items.*.qty'    => 'required|integer|min:1',
            'discount'       => 'nullable|integer|min:0',
            'payment_method' => 'required|in:cash,qris,transfer',
            'paid'           => 'nullable|integer|min:0',
        ]);

        try {
            $sale = DB::transaction(function () use ($r) {
                $qtyById = collect($r->items)->groupBy('id')->map(fn ($g) => $g->sum('qty'));
                $products = Product::whereIn('id', $qtyById->keys())->lockForUpdate()->get()->keyBy('id');

                $subtotal = 0;
                foreach ($qtyById as $id => $qty) {
                    $p = $products[$id];
                    if (! $p->is_active) {
                        throw ValidationException::withMessages(['items' => "{$p->name} tidak aktif."]);
                    }
                    if ($p->stock < $qty) {
                        throw ValidationException::withMessages(['items' => "Stok {$p->name} tidak cukup (sisa {$p->stock})."]);
                    }
                    $subtotal += $p->price * $qty;
                }

                $discount = min((int) $r->discount, $subtotal);
                $total = $subtotal - $discount;
                $paid = $r->payment_method === 'cash' ? (int) $r->paid : $total;

                if ($paid < $total) {
                    throw ValidationException::withMessages(['paid' => 'Uang yang dibayarkan kurang.']);
                }

                $sale = Sale::create([
                    'invoice_no' => $this->invoiceNo(), 'user_id' => auth()->id(),
                    'subtotal' => $subtotal, 'discount' => $discount, 'total' => $total,
                    'paid' => $paid, 'change_amount' => $paid - $total, 'payment_method' => $r->payment_method,
                ]);

                foreach ($qtyById as $id => $qty) {
                    $p = $products[$id];
                    $sale->items()->create(['product_id' => $p->id, 'product_name' => $p->name, 'price' => $p->price, 'qty' => $qty, 'subtotal' => $p->price * $qty]);
                    $p->decrement('stock', $qty);
                    StockMovement::create(['product_id' => $p->id, 'user_id' => auth()->id(), 'type' => 'sale', 'qty' => -$qty, 'stock_after' => $p->stock, 'note' => $sale->invoice_no]);
                }

                return $sale;
            });
        } catch (ValidationException $e) {
            return response()->json(['message' => collect($e->errors())->flatten()->first()], 422);
        }

        return response()->json([
            'invoice_no'  => $sale->invoice_no,
            'change'      => $sale->change_amount,
            'receipt_url' => route('sales.receipt', $sale),
        ]);
    }

    private function invoiceNo(): string
    {
        $prefix = 'INV' . now()->format('ymd') . '-';
        $n = Sale::whereDate('created_at', today())->count() + 1;
        while (Sale::where('invoice_no', $prefix . str_pad($n, 4, '0', STR_PAD_LEFT))->exists()) {
            $n++;
        }
        return $prefix . str_pad($n, 4, '0', STR_PAD_LEFT);
    }
}
