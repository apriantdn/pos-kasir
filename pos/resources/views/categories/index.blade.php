@extends('layouts.app')
@section('title', 'Kategori Produk')
@section('content')
<div class="card p-3" style="max-width:720px">
  <div class="d-flex justify-content-between mb-3"><h6 class="fw-bold mb-0">Daftar Kategori</h6>
    <button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#catModal" data-action="{{ route('categories.store') }}" data-title="Tambah Kategori"><i class="bi bi-plus-lg me-1"></i>Tambah</button></div>
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th class="text-center">Jumlah Produk</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>@forelse($categories as $c)
      <tr><td class="fw-semibold">{{ $c->name }}</td><td class="text-center"><span class="badge bg-primary-subtle text-primary-emphasis">{{ $c->products_count }}</span></td>
      <td class="text-end">
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#catModal" data-action="{{ route('categories.update', $c) }}" data-title="Edit Kategori" data-json="{{ json_encode(['name' => $c->name]) }}"><i class="bi bi-pencil"></i></button>
        <form class="d-inline" method="POST" action="{{ route('categories.destroy', $c) }}" data-confirm="Hapus kategori {{ $c->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
      </td></tr>
    @empty <tr><td colspan="3" class="text-center text-muted py-4">Belum ada kategori</td></tr> @endforelse</tbody>
  </table>
</div>
<div class="modal fade crud-modal" id="catModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-sm"><form class="modal-content" method="POST">
  @csrf <input type="hidden" name="_method" value="POST">
  <div class="modal-header"><h5 class="modal-title modal-title-text">Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><label class="form-label small">Nama Kategori</label><input name="name" class="form-control" required></div>
  <div class="modal-footer"><button class="btn btn-brand w-100">Simpan</button></div>
</form></div></div>
@endsection
