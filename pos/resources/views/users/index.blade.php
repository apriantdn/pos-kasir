@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('content')
<div class="card p-3">
  <div class="d-flex justify-content-between mb-3"><h6 class="fw-bold mb-0">Daftar Pengguna</h6>
    <button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#userModal" data-action="{{ route('users.store') }}" data-title="Tambah Pengguna"><i class="bi bi-plus-lg me-1"></i>Tambah</button></div>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>@foreach($users as $u)
      <tr><td class="fw-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td>
      <td><span class="badge {{ $u->role === 'admin' ? 'bg-primary' : 'bg-info text-dark' }}">{{ ucfirst($u->role) }}</span></td>
      <td>{!! $u->is_active ? '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>' !!}</td>
      <td class="text-end text-nowrap">
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal" data-action="{{ route('users.update', $u) }}" data-title="Edit Pengguna" data-json="{{ json_encode($u->only(['name','email','role','is_active'])) }}"><i class="bi bi-pencil"></i></button>
        @if($u->id !== auth()->id())<form class="d-inline" method="POST" action="{{ route('users.destroy', $u) }}" data-confirm="Hapus pengguna {{ $u->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>@endif
      </td></tr>
    @endforeach</tbody>
  </table></div>
</div>
<div class="modal fade crud-modal" id="userModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="POST" autocomplete="off">
  @csrf <input type="hidden" name="_method" value="POST">
  <div class="modal-header"><h5 class="modal-title modal-title-text">Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-12"><label class="form-label small">Nama</label><input name="name" class="form-control" required></div>
    <div class="col-12"><label class="form-label small">Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="col-6"><label class="form-label small">Role</label><select name="role" class="form-select"><option value="kasir">Kasir</option><option value="admin">Admin</option></select></div>
    <div class="col-6"><label class="form-label small">Password</label><input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan bila tidak diubah"></div>
    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="ua"><label class="form-check-label" for="ua">Akun aktif</label></div></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-brand">Simpan</button></div>
</form></div></div>
@endsection
