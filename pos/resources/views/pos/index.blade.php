@extends('layouts.app')
@section('title', 'Kasir (POS)')
@section('content')
<div class="row g-3">
  <div class="col-lg-7 col-xl-8">
    <div class="card p-3 mb-3">
      <div class="input-group input-group-lg">
        <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
        <input id="search" class="form-control" placeholder="Cari nama / scan kode produk lalu Enter  ( / untuk fokus )" autocomplete="off" autofocus>
        <button class="btn btn-outline-secondary" id="clearSearch" type="button"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="d-flex gap-2 flex-wrap mt-3" id="cats">
        <button class="btn btn-sm btn-brand cat-btn" data-cat="">Semua</button>
        @foreach($categories as $c)<button class="btn btn-sm btn-outline-secondary cat-btn" data-cat="{{ $c->id }}">{{ $c->name }}</button>@endforeach
      </div>
    </div>
    <div id="grid" class="row g-3 row-cols-2 row-cols-md-3 row-cols-xl-4"></div>
  </div>

  <div class="col-lg-5 col-xl-4">
    <div class="card cart-panel p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-1"></i>Keranjang <span id="cartCount" class="badge bg-primary rounded-pill">0</span></h6>
        <button class="btn btn-sm btn-outline-danger" id="clearCart"><i class="bi bi-trash"></i> Kosongkan</button>
      </div>
      <div class="cart-items" id="cartItems"></div>
      <hr class="my-2">
      <div class="d-flex justify-content-between small"><span>Subtotal</span><span id="subtotal">Rp 0</span></div>
      <div class="d-flex justify-content-between align-items-center small my-1">
        <span>Diskon (Rp)</span><input type="number" min="0" id="discount" class="form-control form-control-sm text-end" style="width:130px" value="0">
      </div>
      <div class="d-flex justify-content-between fs-5 fw-bold"><span>Total</span><span id="total" class="text-primary">Rp 0</span></div>

      <div class="row g-2 pay-method my-2">
        @foreach(['cash' => ['Tunai', 'bi-cash'], 'qris' => ['QRIS', 'bi-qr-code'], 'transfer' => ['Transfer', 'bi-bank']] as $k => [$l, $i])
        <div class="col-4"><input type="radio" name="method" id="m-{{ $k }}" value="{{ $k }}" {{ $k === 'cash' ? 'checked' : '' }}><label for="m-{{ $k }}"><i class="bi {{ $i }} d-block fs-5"></i><span class="small">{{ $l }}</span></label></div>
        @endforeach
      </div>

      <div id="cashBox">
        <input type="number" min="0" id="paid" class="form-control mb-2" placeholder="Uang diterima (Rp)">
        <div class="d-flex gap-1 flex-wrap mb-2" id="quick"></div>
        <div class="d-flex justify-content-between"><span>Kembalian</span><span id="change" class="fw-bold text-success">Rp 0</span></div>
      </div>
      <button class="btn btn-brand btn-lg w-100 mt-2" id="payBtn" disabled><i class="bi bi-check2-circle me-1"></i>Bayar</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const PRODUCTS = @json($products);
const CHECKOUT_URL = @json(route('pos.checkout'));
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const COLORS = ['#6366f1','#ec4899','#f59e0b','#10b981','#06b6d4','#8b5cf6','#ef4444','#14b8a6'];
const rp = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const $ = id => document.getElementById(id);

let cart = {}, activeCat = '', busy = false;

function renderGrid() {
  const q = $('search').value.trim().toLowerCase();
  const list = PRODUCTS.filter(p => (!activeCat || String(p.category_id) === activeCat) && (!q || p.name.toLowerCase().includes(q) || p.code.toLowerCase().includes(q)));
  $('grid').innerHTML = list.length ? list.map(p => `
    <div class="col"><div class="card product-card h-100 ${p.stock <= 0 ? 'disabled' : ''}" data-id="${p.id}"><div class="card-body p-2">
      <div class="avatar-box mb-2" style="background:${COLORS[p.id % COLORS.length]}">${esc(p.name.charAt(0).toUpperCase())}</div>
      <div class="fw-semibold small text-truncate" title="${esc(p.name)}">${esc(p.name)}</div>
      <div class="fw-bold text-primary">${rp(p.price)}</div>
      <div class="small ${p.stock <= p.min_stock ? 'text-danger' : 'text-muted'}">${p.stock <= 0 ? 'Habis' : 'Stok ' + p.stock + ' ' + esc(p.unit)}</div>
    </div></div></div>`).join('') : '<div class="col-12 text-center text-muted py-5">Produk tidak ditemukan</div>';
}

function addToCart(id) {
  const p = PRODUCTS.find(x => x.id === id); if (!p) return;
  const cur = cart[id]?.qty || 0;
  if (cur + 1 > p.stock) return toast('warning', `Stok ${p.name} hanya ${p.stock}`);
  cart[id] = { id, name: p.name, price: p.price, qty: cur + 1, stock: p.stock };
  renderCart();
}

function renderCart() {
  const items = Object.values(cart);
  $('cartCount').textContent = items.reduce((a, i) => a + i.qty, 0);
  $('cartItems').innerHTML = items.length ? items.map(i => `
    <div class="cart-row d-flex align-items-center gap-2 py-2 border-bottom">
      <div class="flex-grow-1 lh-sm"><div class="small fw-semibold">${esc(i.name)}</div><div class="small text-muted">${rp(i.price)}</div></div>
      <button class="btn btn-outline-secondary qty-btn" data-act="dec" data-id="${i.id}">−</button>
      <span class="fw-semibold" style="min-width:22px;text-align:center">${i.qty}</span>
      <button class="btn btn-outline-secondary qty-btn" data-act="inc" data-id="${i.id}">+</button>
      <div class="fw-semibold small text-end" style="min-width:78px">${rp(i.price * i.qty)}</div>
      <button class="btn btn-sm text-danger p-0" data-act="del" data-id="${i.id}"><i class="bi bi-x-circle"></i></button>
    </div>`).join('') : '<div class="text-center text-muted py-5"><i class="bi bi-cart-x fs-1 d-block"></i>Keranjang kosong</div>';
  recalc();
}

function totals() {
  const subtotal = Object.values(cart).reduce((a, i) => a + i.price * i.qty, 0);
  const discount = Math.min(Math.max(parseInt($('discount').value) || 0, 0), subtotal);
  return { subtotal, discount, total: subtotal - discount };
}

function recalc() {
  const { subtotal, total } = totals();
  const method = document.querySelector('[name=method]:checked').value;
  const paid = parseInt($('paid').value) || 0;
  $('subtotal').textContent = rp(subtotal);
  $('total').textContent = rp(total);
  $('cashBox').classList.toggle('d-none', method !== 'cash');
  $('change').textContent = rp(Math.max(paid - total, 0));
  $('quick').innerHTML = [total, ...[20000, 50000, 100000].filter(n => n > total)].filter(n => n > 0)
    .map((n, i) => `<button type="button" class="btn btn-sm btn-outline-primary" data-paid="${n}">${i === 0 ? 'Uang pas' : rp(n)}</button>`).join('');
  $('payBtn').disabled = busy || total <= 0 || !Object.keys(cart).length || (method === 'cash' && paid < total);
}

async function checkout() {
  const { discount } = totals();
  const method = document.querySelector('[name=method]:checked').value;
  busy = true; recalc(); $('payBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
  try {
    const res = await fetch(CHECKOUT_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
      body: JSON.stringify({ items: Object.values(cart).map(i => ({ id: i.id, qty: i.qty })), discount, payment_method: method, paid: parseInt($('paid').value) || 0 })
    });
    const data = await res.json();
    if (!res.ok) return Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');

    Object.values(cart).forEach(i => { const p = PRODUCTS.find(x => x.id === i.id); p.stock -= i.qty; });
    cart = {}; $('discount').value = 0; $('paid').value = '';
    renderCart(); renderGrid();
    const r = await Swal.fire({ icon: 'success', title: 'Transaksi berhasil', html: `<div>${data.invoice_no}</div><div class="mt-2">Kembalian: <b>${rp(data.change)}</b></div>`, showCancelButton: true, confirmButtonText: '<i class="bi bi-printer"></i> Cetak Struk', cancelButtonText: 'Transaksi Baru' });
    if (r.isConfirmed) window.open(data.receipt_url + '?print=1', 'struk', 'width=380,height=640');
    $('search').focus();
  } catch (e) {
    Swal.fire('Gagal', 'Koneksi bermasalah, coba lagi.', 'error');
  } finally {
    busy = false; $('payBtn').innerHTML = '<i class="bi bi-check2-circle me-1"></i>Bayar'; recalc();
  }
}

// Events
$('grid').addEventListener('click', e => { const c = e.target.closest('.product-card'); if (c) addToCart(+c.dataset.id); });
$('cartItems').addEventListener('click', e => {
  const b = e.target.closest('[data-act]'); if (!b) return;
  const id = +b.dataset.id, it = cart[id];
  if (b.dataset.act === 'inc') addToCart(id);
  if (b.dataset.act === 'dec') { it.qty--; if (it.qty <= 0) delete cart[id]; renderCart(); }
  if (b.dataset.act === 'del') { delete cart[id]; renderCart(); }
});
$('quick').addEventListener('click', e => { const b = e.target.closest('[data-paid]'); if (b) { $('paid').value = b.dataset.paid; recalc(); } });
$('search').addEventListener('input', renderGrid);
$('search').addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  const q = e.target.value.trim().toLowerCase();
  const hit = PRODUCTS.find(p => p.code.toLowerCase() === q) || (PRODUCTS.filter(p => p.name.toLowerCase().includes(q)).length === 1 ? PRODUCTS.find(p => p.name.toLowerCase().includes(q)) : null);
  if (hit && hit.stock > 0) { addToCart(hit.id); e.target.value = ''; renderGrid(); } else if (q) toast('info', 'Produk tidak ditemukan / belum unik');
});
$('clearSearch').addEventListener('click', () => { $('search').value = ''; renderGrid(); $('search').focus(); });
$('cats').addEventListener('click', e => {
  const b = e.target.closest('.cat-btn'); if (!b) return;
  activeCat = b.dataset.cat;
  document.querySelectorAll('.cat-btn').forEach(x => x.className = 'btn btn-sm cat-btn ' + (x === b ? 'btn-brand' : 'btn-outline-secondary'));
  renderGrid();
});
$('clearCart').addEventListener('click', () => { cart = {}; renderCart(); });
['discount', 'paid'].forEach(id => $(id).addEventListener('input', recalc));
document.querySelectorAll('[name=method]').forEach(r => r.addEventListener('change', recalc));
$('payBtn').addEventListener('click', checkout);
document.addEventListener('keydown', e => {
  if (e.key === '/' && document.activeElement.tagName !== 'INPUT') { e.preventDefault(); $('search').focus(); }
  if (e.key === 'F9' && !$('payBtn').disabled) { e.preventDefault(); checkout(); }
});

renderGrid(); renderCart();
</script>
@endpush
