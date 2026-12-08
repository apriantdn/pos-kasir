@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $cards = [
  ['Omzet Hari Ini', 'Rp ' . number_format($stats['omzet'], 0, ',', '.'), 'bi-cash-stack', '#4f46e5'],
  ['Transaksi', $stats['trx'], 'bi-receipt', '#0ea5e9'],
  ['Item Terjual', $stats['items'], 'bi-box-seam', '#10b981'],
  ['Stok Menipis', $stats['low'], 'bi-exclamation-triangle', '#f59e0b'],
]; @endphp
<div class="row g-3 mb-3">
  @foreach($cards as [$label, $val, $icon, $color])
  <div class="col-6 col-xl-3"><div class="card stat-card p-3"><div class="d-flex justify-content-between align-items-center">
    <div><div class="text-muted small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $val }}</div></div>
    <div class="stat-icon" style="background:{{ $color }}1f;color:{{ $color }}"><i class="bi {{ $icon }}"></i></div>
  </div></div></div>
  @endforeach
</div>

<div class="row g-3">
  <div class="col-xl-8"><div class="card p-3 h-100">
    <div class="d-flex justify-content-between mb-2"><h6 class="fw-bold mb-0">Penjualan 7 Hari Terakhir</h6><a href="{{ route('pos') }}" class="btn btn-sm btn-brand"><i class="bi bi-cart-plus me-1"></i>Buka Kasir</a></div>
    <div style="height:280px"><canvas id="salesChart"></canvas></div>
  </div></div>
  <div class="col-xl-4"><div class="card p-3 h-100">
    <h6 class="fw-bold">Stok Menipis</h6>
    @forelse($lowStock as $p)
      <div class="d-flex justify-content-between align-items-center py-2 border-bottom"><span class="small">{{ $p->name }}</span><span class="badge {{ $p->stock == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $p->stock }} {{ $p->unit }}</span></div>
    @empty <p class="text-muted small mb-0">Semua stok aman 🎉</p> @endforelse
  </div></div>
  <div class="col-12"><div class="card p-3">
    <h6 class="fw-bold">Transaksi Terakhir</h6>
    <div class="table-responsive"><table class="table table-hover align-middle mb-0">
      <thead><tr><th>Invoice</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th class="text-end">Total</th></tr></thead>
      <tbody>@forelse($recent as $s)
        <tr><td><a href="{{ route('sales.show', $s) }}" class="fw-semibold text-decoration-none">{{ $s->invoice_no }}</a></td><td>{{ $s->created_at->format('d/m/Y H:i') }}</td><td>{{ $s->user->name ?? '-' }}</td><td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $s->method_label }}</span></td><td class="text-end fw-semibold">@rp($s->total)</td></tr>
      @empty <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi</td></tr> @endforelse</tbody>
    </table></div>
  </div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  const c = @json($chart);
  const ctx = document.getElementById('salesChart').getContext('2d');
  const g = ctx.createLinearGradient(0, 0, 0, 280); g.addColorStop(0, 'rgba(79,70,229,.45)'); g.addColorStop(1, 'rgba(79,70,229,0)');
  new Chart(ctx, { type: 'line', data: { labels: c.labels, datasets: [{ label: 'Omzet', data: c.data, borderColor: '#4f46e5', backgroundColor: g, fill: true, tension: .4, pointRadius: 4 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: x => 'Rp ' + x.parsed.y.toLocaleString('id-ID') } } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } } } } });
</script>
@endpush
