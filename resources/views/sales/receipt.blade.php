<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Struk {{ $sale->invoice_no }}</title>
<style>
  body{font-family:'Courier New',monospace;font-size:12px;width:300px;margin:0 auto;padding:10px;color:#000}
  .c{text-align:center}.r{text-align:right}hr{border:0;border-top:1px dashed #000;margin:6px 0}
  table{width:100%;border-collapse:collapse}td{vertical-align:top;padding:1px 0}
  .actions{margin-top:14px;text-align:center}.actions button{padding:6px 14px;cursor:pointer}
  @media print{.actions{display:none}body{width:100%}}
</style></head>
<body onload="if (location.search.includes('print')) window.print()">
  <div class="c"><b style="font-size:15px">{{ config('pos.name') }}</b><br>{{ config('pos.address') }}<br>Telp: {{ config('pos.phone') }}</div>
  <hr>
  <table>
    <tr><td>No</td><td class="r">{{ $sale->invoice_no }}</td></tr>
    <tr><td>Tanggal</td><td class="r">{{ $sale->created_at->format('d/m/Y H:i') }}</td></tr>
    <tr><td>Kasir</td><td class="r">{{ $sale->user->name ?? '-' }}</td></tr>
  </table>
  <hr>
  <table>
    @foreach($sale->items as $i)
      <tr><td colspan="2">{{ $i->product_name }}</td></tr>
      <tr><td>{{ $i->qty }} x {{ number_format($i->price, 0, ',', '.') }}</td><td class="r">{{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>
    @endforeach
  </table>
  <hr>
  <table>
    <tr><td>Subtotal</td><td class="r">{{ number_format($sale->subtotal, 0, ',', '.') }}</td></tr>
    @if($sale->discount > 0)<tr><td>Diskon</td><td class="r">-{{ number_format($sale->discount, 0, ',', '.') }}</td></tr>@endif
    <tr><td><b>TOTAL</b></td><td class="r"><b>{{ number_format($sale->total, 0, ',', '.') }}</b></td></tr>
    <tr><td>Bayar ({{ $sale->method_label }})</td><td class="r">{{ number_format($sale->paid, 0, ',', '.') }}</td></tr>
    <tr><td>Kembali</td><td class="r">{{ number_format($sale->change_amount, 0, ',', '.') }}</td></tr>
  </table>
  <hr>
  <div class="c">Terima kasih atas kunjungan Anda!<br>Barang yang sudah dibeli tidak dapat ditukar.</div>
  <div class="actions"><button onclick="window.print()">Cetak</button> <button onclick="window.close()">Tutup</button></div>
</body></html>
