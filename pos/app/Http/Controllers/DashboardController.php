<?php

namespace App\Http\Controllers;

use App\Models\{Product, Sale, SaleItem};
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $todaySales = Sale::whereDate('created_at', $today);

        $stats = [
            'omzet' => (clone $todaySales)->sum('total'),
            'trx'   => (clone $todaySales)->count(),
            'items' => SaleItem::whereHas('sale', fn ($q) => $q->whereDate('created_at', $today))->sum('qty'),
            'low'   => Product::where('is_active', true)->whereColumn('stock', '<=', 'min_stock')->count(),
        ];

        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
        $totals = Sale::selectRaw('DATE(created_at) as d, SUM(total) as t')
            ->whereDate('created_at', '>=', $days->first())
            ->groupBy('d')->pluck('t', 'd');

        $chart = [
            'labels' => $days->map(fn ($d) => Carbon::parse($d)->format('d M'))->values(),
            'data'   => $days->map(fn ($d) => (int) ($totals[$d] ?? 0))->values(),
        ];

        $lowStock = Product::where('is_active', true)->whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->take(6)->get();
        $recent = Sale::with('user')->latest()->take(6)->get();

        return view('dashboard', compact('stats', 'chart', 'lowStock', 'recent'));
    }
}
