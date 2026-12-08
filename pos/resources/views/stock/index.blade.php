@extends('layouts.app')
@section('title', 'Manajemen Stok')
@section('content')
<div class="row g-3">
  <div class="col-lg-4"><div class="card p-3">
    <h6 class="fw-bold mb-3">Penyesuaian Stok</h6>
    <form method="POST" action="{{ route('stock.store') }}">@csrf
      <div class="mb-3"><label class="form-label small">Produk</label>
        <select name="product_id" id="sp" class="form-select" required>
          <option value="">- pilih produk -</option>
          @foreach($products as $p)<option value="{{ $p->id }}" data-stock="{{ $p->stock }}" data-unit="{{ $p->unit }}" @selected(old('product_id') == $p->id)>{{ $p->code }} - {{ $p->name }}</option>@endforeach
        </select><div class="form-text" id="curStock"></div></div>
      <div class="mb-3"><label class="form-label small">Jenis</label>
        <div class="btn-group w-100">
          <input type="radio" class="btn-check" name="type" id="t1" value="in" checked><label class="btn btn-outline-success" for="t1">Masuk</label>
          <input type="radio" class="btn-check" name="type" id="t2" value="out"><label class="btn btn-outline-danger" for="t2">Keluar</label>
          <input type="radio" class="btn-check" name="type" id="t3" value="adjust"><label class="btn btn-outline-primary" for="t3">Opname</label>
        </div><div class="form-text" id="typeHint">Menambah stok dari pembelian/restock.</div></div>
      <div class="mb-3"><label class="form-label small">Jumlah</label><input type="number" min="0" name="qty" class="form-control" value="{{ old('qty') }}" required></div>
      <div class="mb-3"><label class="form-label small">Catatan</label><input name="note" class="form-control" value="{{ old('note') }}" placeholder="Opsional"></div>
      <button class="btn btn-brand w-100">Simpan</button>
    </form>
  </div></div>
  <div class="col-lg-8"><div class="card p-3">
    <h6 class="fw-bold mb-3">Riwayat Pergerakan Stok</h6>
    <div class="table-responsive"><table class="table table-sm align-middle">
      <thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="text-end">Perubahan</th><th class="text-end">Stok Akhir</th><th>Ket.</th></tr></thead>
      <tbody>@foreach($movements as $m)
        <tr><td class="small">{{ $m->created_at->format('d/m H:i') }}</td><td>{{ $m->product->name ?? '-' }}</td>
        <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ \App\Models\StockMovement::LABELS[$m->type] ?? $m->type }}</span></td>
        <td class="text-end fw-semibold {{ $m->qty >= 0 ? 'text-success' : 'text-danger' }}">{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td><td class="text-end">{{ $m->stock_after }}</td><td class="small text-muted">{{ $m->note }}</td></tr>
      @endforeach</tbody>
    </table></div>{{ $movements->links() }}
  </div></div>
</div>
@endsection
@push('scripts')
<script>
const sp = document.getElementById('sp'), hints = { in: 'Menambah stok dari pembelian/restock.', out: 'Mengurangi stok (rusak, hilang, dll).', adjust: 'Opname: isi jumlah stok SEBENARNYA di rak.' };
sp.addEventListener('change', () => { const o = sp.selectedOptions[0]; document.getElementById('curStock').textContent = o.dataset.stock !== undefined ? `Stok saat ini: ${o.dataset.stock} ${o.dataset.unit}` : ''; });
document.querySelectorAll('[name=type]').forEach(r => r.addEventListener('change', () => document.getElementById('typeHint').textContent = hints[r.value]));
sp.dispatchEvent(new Event('change'));
</script>
@endpush
