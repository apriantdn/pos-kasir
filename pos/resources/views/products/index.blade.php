@extends('layouts.app')
@section('title', 'Data Produk')
@section('content')
<div class="card p-3">
  <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex flex-wrap gap-2" method="GET">
      <input name="q" value="{{ request('q') }}" class="form-control" style="width:220px" placeholder="Cari nama / kode...">
      <select name="category" class="form-select" style="width:170px" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
      </select>
      <select name="stock" class="form-select" style="width:150px" onchange="this.form.submit()">
        <option value="">Semua stok</option><option value="low" @selected(request('stock') === 'low')>Stok menipis</option>
      </select>
      <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <button class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#productModal" data-action="{{ route('products.store') }}" data-title="Tambah Produk"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</button>
  </div>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-center">Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($products as $p)
      <tr>
        <td><code>{{ $p->code }}</code></td><td class="fw-semibold">{{ $p->name }}</td><td>{{ $p->category->name ?? '-' }}</td>
        <td class="text-end">@rp($p->price)</td>
        <td class="text-center"><span class="badge {{ $p->stock <= 0 ? 'bg-danger' : ($p->is_low ? 'bg-warning text-dark' : 'bg-success') }}">{{ $p->stock }} {{ $p->unit }}</span></td>
        <td>{!! $p->is_active ? '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>' !!}</td>
        <td class="text-end text-nowrap">
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productModal" data-action="{{ route('products.update', $p) }}" data-title="Edit Produk" data-json="{{ json_encode($p->only(['code','name','category_id','price','stock','min_stock','unit','is_active'])) }}"><i class="bi bi-pencil"></i></button>
          <form class="d-inline" method="POST" action="{{ route('products.destroy', $p) }}" data-confirm="Hapus produk {{ $p->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    @empty <tr><td colspan="7" class="text-center text-muted py-5">Belum ada produk</td></tr> @endforelse
    </tbody>
  </table></div>
  {{ $products->links() }}
</div>

<div class="modal fade crud-modal" id="productModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="POST">
  @csrf <input type="hidden" name="_method" value="POST">
  <div class="modal-header"><h5 class="modal-title modal-title-text">Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-5"><label class="form-label small">Kode / Barcode</label><input name="code" class="form-control" required></div>
    <div class="col-7"><label class="form-label small">Nama Produk</label><input name="name" class="form-control" required></div>
    <div class="col-6"><label class="form-label small">Kategori</label><select name="category_id" class="form-select"><option value="">- Tanpa kategori -</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-6"><label class="form-label small">Harga Jual (Rp)</label><input type="number" min="0" name="price" class="form-control" required></div>
    <div class="col-4" data-create-only><label class="form-label small">Stok Awal</label><input type="number" min="0" name="stock" class="form-control" value="0"></div>
    <div class="col-4"><label class="form-label small">Stok Minimum</label><input type="number" min="0" name="min_stock" class="form-control" value="5" required></div>
    <div class="col-4"><label class="form-label small">Satuan</label><input name="unit" class="form-control" value="pcs" required></div>
    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="pa"><label class="form-check-label" for="pa">Produk aktif (tampil di kasir)</label></div></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan</button></div>
</form></div></div>
@endsection
