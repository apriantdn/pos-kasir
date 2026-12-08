@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('content')
<div class="card p-4" style="max-width:820px">
  <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
    <div><h5 class="fw-bold mb-1">{{ $sale->invoice_no }}</h5><div class="text-muted small">{{ $sale->created_at->format('d F Y, H:i') }} · Kasir: {{ $sale->user->name ?? '-' }} · {{ $sale->method_label }}</div></div>
    <div><a href="{{ route('sales.index') }}" class="btn btn-light">Kembali</a> <a target="_blank" href="{{ route('sales.receipt', $sale) }}?print=1" class="btn btn-brand"><i class="bi bi-printer me-1"></i>Cetak Struk</a></div>
  </div>
  <table class="table align-middle">
    <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>@foreach($sale->items as $i)<tr><td>{{ $i->product_name }}</td><td class="text-end">@rp($i->price)</td><td class="text-center">{{ $i->qty }}</td><td class="text-end">@rp($i->subtotal)</td></tr>@endforeach</tbody>
    <tfoot>
      <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">@rp($sale->subtotal)</td></tr>
      <tr><td colspan="3" class="text-end">Diskon</td><td class="text-end">- @rp($sale->discount)</td></tr>
      <tr class="fw-bold fs-5"><td colspan="3" class="text-end">Total</td><td class="text-end text-primary">@rp($sale->total)</td></tr>
      <tr><td colspan="3" class="text-end">Dibayar</td><td class="text-end">@rp($sale->paid)</td></tr>
      <tr><td colspan="3" class="text-end">Kembalian</td><td class="text-end">@rp($sale->change_amount)</td></tr>
    </tfoot>
  </table>
</div>
@endsection
