@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
<div class="card p-3">
  <form class="row g-2 mb-3" method="GET">
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari no. invoice..."></div>
    <div class="col-6 col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
    <div class="col-6 col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-brand"><i class="bi bi-funnel me-1"></i>Filter</button> <a href="{{ route('sales.index') }}" class="btn btn-light">Reset</a></div>
  </form>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>Invoice</th><th>Waktu</th><th>Kasir</th><th class="text-center">Item</th><th>Metode</th><th class="text-end">Total</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>@forelse($sales as $s)
      <tr><td class="fw-semibold">{{ $s->invoice_no }}</td><td>{{ $s->created_at->format('d/m/Y H:i') }}</td><td>{{ $s->user->name ?? '-' }}</td><td class="text-center">{{ $s->items_count }}</td>
      <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $s->method_label }}</span></td><td class="text-end fw-semibold">@rp($s->total)</td>
      <td class="text-end text-nowrap"><a href="{{ route('sales.show', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
        <a href="{{ route('sales.receipt', $s) }}?print=1" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a></td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted py-5">Tidak ada transaksi</td></tr> @endforelse</tbody>
  </table></div>
  {{ $sales->links() }}
</div>
@endsection
