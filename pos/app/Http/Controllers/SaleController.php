<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $r)
    {
        $sales = Sale::with('user')->withCount('items')
            ->when(! auth()->user()->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()))
            ->when($r->q, fn ($q, $s) => $q->where('invoice_no', 'like', "%$s%"))
            ->when($r->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($r->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()->paginate(12)->withQueryString();

        return view('sales.index', compact('sales'));
    }

    private function authorizeSale(Sale $sale): void
    {
        abort_unless(auth()->user()->isAdmin() || $sale->user_id === auth()->id(), 403);
    }

    public function show(Sale $sale)
    {
        $this->authorizeSale($sale);
        return view('sales.show', ['sale' => $sale->load(['items', 'user'])]);
    }

    public function receipt(Sale $sale)
    {
        $this->authorizeSale($sale);
        return view('sales.receipt', ['sale' => $sale->load(['items', 'user'])]);
    }
}
