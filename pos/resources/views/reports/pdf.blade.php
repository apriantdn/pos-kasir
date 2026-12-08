<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Laporan Penjualan</title>
<style>
  body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
  h2{margin:0}.muted{color:#666}
  table{width:100%;border-collapse:collapse;margin:8px 0 16px}
  th{background:#4f46e5;color:#fff;text-align:left;padding:5px;font-size:10px}
  td{border-bottom:1px solid #ddd;padding:4px 5px}
  .r{text-align:right}.c{text-align:center}tfoot td{font-weight:bold;background:#f3f4f6}
</style></head><body>
  <h2>{{ config('pos.name') }}</h2>
  <div class="muted">{{ config('pos.address') }}</div><hr>
  <h3 style="margin:6px 0">Laporan Penjualan</h3>
  <div class="muted">Periode: {{ $from->format('d/m/Y') }} s.d. {{ $to->format('d/m/Y') }} &middot; Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

  <table style="margin-top:10px"><tr>
    <td><b>Total Omzet</b><br>Rp {{ number_format($summary['omzet'], 0, ',', '.') }}</td>
    <td><b>Transaksi</b><br>{{ $summary['trx'] }}</td>
    <td><b>Item Terjual</b><br>{{ $summary['items'] }}</td>
    <td><b>Total Diskon</b><br>Rp {{ number_format($summary['discount'], 0, ',', '.') }}</td>
  </tr></table>

  <b>Rekap Harian</b>
  <table><thead><tr><th>Tanggal</th><th class="c">Transaksi</th><th class="c">Item</th><th class="r">Omzet</th></tr></thead><tbody>
    @foreach($daily as $d => $x)<tr><td>{{ \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') }}</td><td class="c">{{ $x['trx'] }}</td><td class="c">{{ $x['items'] }}</td><td class="r">Rp {{ number_format($x['total'], 0, ',', '.') }}</td></tr>@endforeach
  </tbody></table>

  <b>Detail Transaksi</b>
  <table><thead><tr><th>Invoice</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th class="r">Diskon</th><th class="r">Total</th></tr></thead><tbody>
    @foreach($sales as $s)<tr><td>{{ $s->invoice_no }}</td><td>{{ $s->created_at->format('d/m/Y H:i') }}</td><td>{{ $s->user->name ?? '-' }}</td><td>{{ $s->method_label }}</td><td class="r">{{ number_format($s->discount, 0, ',', '.') }}</td><td class="r">{{ number_format($s->total, 0, ',', '.') }}</td></tr>@endforeach
  </tbody><tfoot><tr><td colspan="4" class="r">TOTAL</td><td class="r">{{ number_format($summary['discount'], 0, ',', '.') }}</td><td class="r">{{ number_format($summary['omzet'], 0, ',', '.') }}</td></tr></tfoot></table>

  <b>10 Produk Terlaris</b>
  <table><thead><tr><th>Produk</th><th class="c">Qty</th><th class="r">Nilai</th></tr></thead><tbody>
    @foreach($top as $t)<tr><td>{{ $t->product_name }}</td><td class="c">{{ $t->qty }}</td><td class="r">Rp {{ number_format($t->total, 0, ',', '.') }}</td></tr>@endforeach
  </tbody></table>
</body></html>
