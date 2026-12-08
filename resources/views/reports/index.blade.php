@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('content')
<div class="card p-3 mb-3">
  <form class="row g-2 align-items-end" method="GET">
    <div class="col-6 col-md-3"><label class="form-label small">Dari tanggal</label><input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control"></div>
    <div class="col-6 col-md-3"><label class="form-label small">Sampai tanggal</label><input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control"></div>
    <div class="col-auto d-flex gap-2 flex-wrap">
      <button class="btn btn-brand"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
      <a class="btn btn-outline-danger" href="{{ route('reports.pdf', request()->query()) }}"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
      <a class="btn btn-outline-success" href="{{ route('reports.csv', request()->query()) }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Excel (CSV)</a>
      <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
    </div>
  </form>
</div>

@php $cards = [['Total Omzet', 'Rp ' . number_format($summary['omzet'], 0, ',', '.'), '#4f46e5'], ['Transaksi', $summary['trx'], '#0ea5e9'], ['Item Terjual', $summary['items'], '#10b981'], ['Rata-rata / Transaksi', 'Rp ' . number_format($summary['avg'], 0, ',', '.'), '#f59e0b']]; @endphp
<div class="row g-3 mb-3">
  @foreach($cards as [$l, $v, $c])<div class="col-6 col-xl-3"><div class="card p-3 stat-card" style="border-left:5px solid {{ $c }}"><div class="text-muted small">{{ $l }}</div><div class="fs-4 fw-bold">{{ $v }}</div></div></div>@endforeach
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6"><div class="card p-3 h-100"><h6 class="fw-bold">Rekap Harian</h6>
    <table class="table table-sm mb-0"><thead><tr><th>Tanggal</th><th class="text-center">Trx</th><th class="text-center">Item</th><th class="text-end">Omzet</th></tr></thead>
    <tbody>@forelse($daily as $d => $x)<tr><td>{{ \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') }}</td><td class="text-center">{{ $x['trx'] }}</td><td class="text-center">{{ $x['items'] }}</td><td class="text-end">@rp($x['total'])</td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data</td></tr>@endforelse</tbody></table></div></div>
  <div class="col-lg-6"><div class="card p-3 h-100"><h6 class="fw-bold">Produk Terlaris & Metode Bayar</h6>
    <table class="table table-sm"><thead><tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Nilai</th></tr></thead>
    <tbody>@forelse($top as $t)<tr><td>{{ $t->product_name }}</td><td class="text-center">{{ $t->qty }}</td><td class="text-end">@rp($t->total)</td></tr>@empty<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data</td></tr>@endforelse</tbody></table>
    <div class="d-flex gap-2 flex-wrap">@foreach($byMethod as $m => $x)<span class="badge bg-primary-subtle text-primary-emphasis">{{ \App\Models\Sale::METHODS[$m] ?? $m }}: {{ $x['count'] }} trx · @rp($x['total'])</span>@endforeach</div></div></div>
</div>

<div class="card p-3"><h6 class="fw-bold">Detail Transaksi</h6>
  <div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0">
    <thead><tr><th>Invoice</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th class="text-end">Diskon</th><th class="text-end">Total</th></tr></thead>
    <tbody>@forelse($sales as $s)<tr><td>{{ $s->invoice_no }}</td><td>{{ $s->created_at->format('d/m/Y H:i') }}</td><td>{{ $s->user->name ?? '-' }}</td><td>{{ $s->method_label }}</td><td class="text-end">@rp($s->discount)</td><td class="text-end fw-semibold">@rp($s->total)</td></tr>
    @empty<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini</td></tr>@endforelse</tbody>
    <tfoot><tr class="fw-bold"><td colspan="4" class="text-end">TOTAL</td><td class="text-end">@rp($summary['discount'])</td><td class="text-end">@rp($summary['omzet'])</td></tr></tfoot>
  </table></div>
</div>
@endsection
