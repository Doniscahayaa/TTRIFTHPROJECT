<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TTRIFTH - Keranjang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e}
    body{background:#fff;color:#222}
    .app-header{padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:44px}
    .cart-list{padding:12px}
    .cart-item{background:#f3f3f3;border-radius:10px;padding:10px;margin-bottom:12px;display:flex;gap:12px;align-items:center}
    .thumb{width:72px;height:72px;background:#fff;border-radius:8px;display:flex;align-items:center;justify-content:center}
    .thumb img{max-width:64px;max-height:64px}
    .item-info{flex:1}
    .item-title{font-weight:600}
    .item-price{font-weight:700;color:#333;margin-top:6px}
    .progress-gray{height:8px;background:#d0d0d0;border-radius:6px;margin-top:8px}
    .actions{display:flex;gap:8px;margin-top:8px}
    .btn-buy{background:var(--green);border:none;color:#fff;padding:6px 12px;border-radius:6px;font-weight:600}
    .btn-remove{background:#d32f2f;border:none;color:#fff;padding:6px 12px;border-radius:6px;font-weight:600}
    .summary-box{height:48px;border-radius:8px;background:#e6e6e6;margin:12px 0}
    .bottom-nav{position:fixed;left:0;right:0;bottom:0;background:var(--maroon);height:64px;display:flex;align-items:center;justify-content:space-around;z-index:2000;box-shadow:0 -4px 12px rgba(0,0,0,.12)}
    .bottom-nav a{color:#fff;text-decoration:none;font-size:20px}
    .page-wrap{padding-bottom:92px}
  </style>
</head>
<body>

  <header class="app-header">
    <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="TTRIFTH"></div>
    @include('partials.topmenu')
  </header>

  <main class="page-wrap container-fluid">
    <div class="cart-list">
      <h4>Keranjang</h4>

      @php
        $cart = session('cart', []);
        $total = 0;
      @endphp

      @if(empty($cart))
        <p class="text-muted">Keranjang kosong.</p>
        <a href="{{ route('buyer.home') }}" class="btn btn-secondary">Kembali</a>
      @else
        @foreach($cart as $item)
          @php $subtotal = $item['harga'] * $item['qty']; $total += $subtotal; @endphp
          <div class="cart-item">
            <div class="thumb">
              @if(!empty($item['gambar']))
                <img src="{{ \Illuminate\Support\Facades\Storage::url($item['gambar']) }}" alt="{{ $item['nama_produk'] }}">
              @else
                <img src="{{ asset('images/placeholder.png') }}" alt="placeholder">
              @endif
            </div>
            <div class="item-info">
              <div class="item-title">{{ $item['nama_produk'] }}</div>
              <div class="item-price">Rp {{ number_format($subtotal,0,',','.') }}</div>
              <div class="progress-gray"></div>
              <div class="actions">
                <form action="{{ route('checkout') }}" method="GET" style="margin-right:8px">
                  <button type="submit" class="btn-buy">BELI</button>
                </form>
                <form action="{{ route('cart.remove', ['product' => $item['id']]) }}" method="POST" onsubmit="return confirm('Hapus item dari keranjang?');">
                  @csrf
                  <button type="submit" class="btn-remove">HAPUS</button>
                </form>
              </div>
            </div>
          </div>
        @endforeach

        <div class="summary-box d-flex align-items-center justify-content-between px-3">
          <div>Total</div>
          <div><strong>Rp {{ number_format($total,0,',','.') }}</strong></div>
        </div>

        <form action="{{ route('checkout') }}" method="GET" class="mt-3">
          <button class="btn btn-buy w-100">Checkout</button>
        </form>
      @endif
    </div>
  </main>

  <nav class="bottom-nav">
    <a href="{{ route('buyer.home') }}"><i class="bi bi-house-fill"></i></a>
    <a href="{{ route('buyer.search') }}"><i class="bi bi-search"></i></a>
    <a href="{{ route('buyer.cart') }}"><i class="bi bi-cart-fill"></i></a>
    <a href="{{ route('buyer.profile') }}"><i class="bi bi-person-circle"></i></a>
  </nav>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
