<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Invoice {{ $order->code }} - TTRIFTH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e}
    body{background:#fff;color:#222;font-size:14px}
    .app-header{padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:44px}
    .invoice-wrap{max-width:860px;margin:0 auto;padding:16px}
    .inv-head{border-bottom:4px solid var(--maroon);padding-bottom:12px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center}
    .inv-title{font-weight:800;font-size:22px;color:#111;margin:0}
    .badge-code{background:var(--maroon);color:#fff;padding:6px 12px;border-radius:8px;font-weight:600;font-size:13px}
    .section-box{background:#f5f5f5;border-radius:12px;padding:14px;margin-bottom:16px}
    .section-box h6{font-weight:700;font-size:13px;margin-bottom:8px}
    table.items{width:100%;font-size:12px}
    table.items th{background:#ececec;font-weight:600;padding:6px}
    table.items td{padding:6px;vertical-align:top;border-top:1px solid #ddd}
    .summary{display:flex;flex-direction:column;gap:4px;font-size:13px}
    .summary-row{display:flex;justify-content:space-between}
    .total-row{font-weight:800;font-size:16px;border-top:2px solid #ccc;padding-top:8px;margin-top:4px}
    .print-btn{background:var(--maroon);color:#fff;border:none;padding:10px 18px;border-radius:8px;font-weight:600}
    .print-btn:hover{background:#531321}
    .back-link{color:var(--maroon);text-decoration:none;font-weight:600}
    @media print { .app-header,.print-area-actions,.back-link{display:none !important} body{background:#fff} .invoice-wrap{box-shadow:none} }
  </style>
</head>
<body>
  <header class="app-header">
    <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="TTRIFTH"></div>
    <div class="small text-muted">Invoice</div>
    @include('partials.topmenu')
  </header>

  <main class="invoice-wrap">
    <div class="inv-head">
      <h1 class="inv-title">Bukti Pembelian</h1>
      <div class="badge-code">{{ $order->code }}</div>
    </div>

    <div class="section-box">
      <h6>DATA PEMBELI</h6>
      <div>Nama: {{ $order->user->name }}</div>
      <div>Email: {{ $order->user->email }}</div>
      <div>Alamat: {{ $order->address ?? ($order->user->address ?? 'Tidak tersedia') }}</div>
      @if($order->user->phone)<div>Telp: {{ $order->user->phone }}</div>@endif
      <div>Tanggal: {{ $order->created_at->format('d M Y H:i') }}</div>
    </div>

    <div class="section-box">
      <h6>ITEM PESANAN</h6>
      <div class="table-responsive">
        <table class="items">
          <thead>
            <tr>
              <th>#</th>
              <th>Produk</th>
              <th>Harga</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
          @php $row=1; @endphp
          @foreach($order->items as $it)
            <tr>
              <td>{{ $row++ }}</td>
              <td>{{ $it->nama_produk }}</td>
              <td>Rp {{ number_format($it->harga,0,',','.') }}</td>
              <td>{{ $it->qty }}</td>
              <td>Rp {{ number_format($it->harga * $it->qty,0,',','.') }}</td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="section-box">
      <h6>RINCIAN PEMBAYARAN</h6>
      @php $subtotal = $order->items->sum(fn($i)=> $i->harga * $i->qty); @endphp
      <div class="summary">
        <div class="summary-row"><span>Subtotal</span><span>Rp {{ number_format($subtotal,0,',','.') }}</span></div>
        <div class="summary-row"><span>Ongkir</span><span>Rp {{ number_format($order->shipping,0,',','.') }}</span></div>
        <div class="total-row d-flex justify-content-between"><span>Total</span><span>Rp {{ number_format($order->total,0,',','.') }}</span></div>
      </div>
    </div>

    <div class="section-box">
      <h6>CATATAN</h6>
      <p style="font-size:12px" class="mb-0">Simpan halaman ini sebagai bukti pembelian Anda. Untuk bantuan lebih lanjut hubungi admin.</p>
    </div>

    <div class="print-area-actions d-flex gap-2 mt-3">
      <button onclick="window.print()" class="print-btn"><i class="bi bi-printer me-1"></i>Cetak / Simpan PDF</button>
      <a href="{{ route('buyer.home') }}" class="back-link">&larr; Kembali ke Beranda</a>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>