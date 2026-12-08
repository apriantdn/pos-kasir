<?php

namespace App\Http\Controllers;

use App\Models\{Product, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index()
    {
        return view('stock.index', [
            'products'  => Product::orderBy('name')->get(['id', 'code', 'name', 'stock', 'unit']),
            'movements' => StockMovement::with(['product', 'user'])->latest()->paginate(12),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,adjust',
            'qty'        => ['required', 'integer', $r->type === 'adjust' ? 'min:0' : 'min:1'],
            'note'       => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($data) {
            $p = Product::lockForUpdate()->findOrFail($data['product_id']);
            $change = match ($data['type']) {
                'in'     => $data['qty'],
                'out'    => -$data['qty'],
                'adjust' => $data['qty'] - $p->stock,
            };

            if ($p->stock + $change < 0) {
                throw ValidationException::withMessages(['qty' => 'Stok tidak mencukupi untuk dikurangi.']);
            }

            $p->update(['stock' => $p->stock + $change]);
            StockMovement::create([
                'product_id' => $p->id, 'user_id' => auth()->id(), 'type' => $data['type'],
                'qty' => $change, 'stock_after' => $p->stock, 'note' => $data['note'] ?? null,
            ]);
        });

        return back()->with('success', 'Stok berhasil diperbarui.');
    }
}
