<?php

namespace App\Http\Controllers;

use App\Models\{Sale, SaleItem};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        return view('reports.index', $this->data($r));
    }

    public function pdf(Request $r)
    {
        $d = $this->data($r);
        return Pdf::loadView('reports.pdf', $d)->setPaper('a4')
            ->download('laporan-penjualan-' . $d['from']->format('Ymd') . '-' . $d['to']->format('Ymd') . '.pdf');
    }

    public function csv(Request $r)
    {
        $d = $this->data($r);
        $name = 'laporan-penjualan-' . $d['from']->format('Ymd') . '-' . $d['to']->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['Invoice', 'Tanggal', 'Kasir', 'Metode', 'Subtotal', 'Diskon', 'Total'], ';');
            foreach ($d['sales'] as $s) {
                fputcsv($out, [$s->invoice_no, $s->created_at->format('d/m/Y H:i'), $s->user->name ?? '-', $s->method_label, $s->subtotal, $s->discount, $s->total], ';');
            }
            fputcsv($out, ['', '', '', 'TOTAL', '', $d['summary']['discount'], $d['summary']['omzet']], ';');
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function data(Request $r): array
    {
        $from = Carbon::parse($r->input('from', today()->toDateString()))->startOfDay();
        $to = Carbon::parse($r->input('to', today()->toDateString()))->endOfDay();
        if ($to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $sales = Sale::with(['user', 'items'])->whereBetween('created_at', [$from, $to])->orderBy('created_at')->get();

        $summary = [
            'omzet'    => $sales->sum('total'),
            'trx'      => $sales->count(),
            'items'    => $sales->sum(fn ($s) => $s->items->sum('qty')),
            'discount' => $sales->sum('discount'),
            'avg'      => $sales->count() ? (int) round($sales->avg('total')) : 0,
        ];

        $byMethod = $sales->groupBy('payment_method')->map(fn ($g) => ['count' => $g->count(), 'total' => $g->sum('total')]);
        $daily = $sales->groupBy(fn ($s) => $s->created_at->toDateString())
            ->map(fn ($g) => ['trx' => $g->count(), 'items' => $g->sum(fn ($s) => $s->items->sum('qty')), 'total' => $g->sum('total')]);
        $top = SaleItem::selectRaw('product_name, SUM(qty) as qty, SUM(subtotal) as total')
            ->whereIn('sale_id', $sales->pluck('id'))->groupBy('product_name')->orderByDesc('qty')->limit(10)->get();

        return compact('from', 'to', 'sales', 'summary', 'byMethod', 'daily', 'top');
    }
}
