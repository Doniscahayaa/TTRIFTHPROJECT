<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $product->nama_produk }} - TTRIFTH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e}
    body{background:#fff;color:#222}
    .app-header{padding:8px 12px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:36px}
    .product-image{width:100%;background:#fff;display:flex;align-items:center;justify-content:center;padding:18px}
    .product-image img{max-width:100%;height:auto;max-height:320px}
    .content{padding:14px}
    .title{font-weight:800;font-size:20px}
    .price{color:#111;font-weight:800;font-size:18px;margin:6px 0}
    .tags{display:flex;gap:8px;margin-bottom:8px}
    .tag{padding:6px 8px;border-radius:50px;font-size:12px;color:#fff;background:#6c2b36}
    .desc{white-space:pre-wrap;font-size:13px;color:#333}
    .buy-bar{position:fixed;left:0;right:0;bottom:0;background:#fff;border-top:6px solid var(--maroon);display:flex;align-items:center;justify-content:space-between;padding:10px 14px}
    .btn-buy{background:var(--green);border:none;color:#fff;padding:12px 20px;border-radius:6px;font-weight:700}
    .cart-btn{background:var(--maroon);color:#fff;border:none;padding:12px 14px;border-radius:6px}
    .page-wrap{padding-bottom:92px}
  </style>
</head>
<body>
  <header class="app-header">
    <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="TTRIFTH"></div>
    @include('partials.topmenu')
  </header>
  <div class="logo"><a href="{{ route('buyer.home') }}">&larr; Back</a></div>

  <main class="page-wrap">
    <div class="product-image">
      @if($product->gambar && \Illuminate\Support\Facades\Storage::exists($product->gambar))
        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->gambar) }}" alt="{{ $product->nama_produk }}">
      @elseif($product->gambar)
        {{-- Fallback if Storage::exists can't find it --}}
        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
      @else
        <img src="{{ asset('images/placeholder.png') }}" alt="placeholder">
      @endif
    </div>

    <div class="content container-fluid">
      <div class="title">{{ $product->nama_produk }}</div>
      <div class="price">Rp {{ number_format($product->harga,2,',','.') }}</div>

      @php $cg = \Illuminate\Support\Facades\Schema::hasColumn('products','category_group') ? ($product->category_group ?? null) : null; $cs = \Illuminate\Support\Facades\Schema::hasColumn('products','category_sub') ? ($product->category_sub ?? null) : null; @endphp
      @if($cg || $cs)
        <div class="tags">
          @if($cg)<span class="tag">{{ $cg }}</span>@endif
          @if($cs)<span class="tag" style="background:#0d6efd">{{ $cs }}</span>@endif
        </div>
      @endif

      <h6>DESKRIPSI</h6>
      <div class="desc">
        {{ $product->deskripsi }}
      </div>

      {{-- Additional placeholder sections like related items --}}
      <div style="height:18px"></div>
      <div class="row">
        <div class="col-4"><div style="height:80px;background:#eee;border-radius:8px"></div></div>
        <div class="col-4"><div style="height:80px;background:#eee;border-radius:8px"></div></div>
        <div class="col-4"><div style="height:80px;background:#eee;border-radius:8px"></div></div>
      </div>

    </div>
  </main>

  <div class="buy-bar">
    <form action="{{ route('buy.now', $product) }}" method="POST" style="margin:0 0 0 auto">
        @csrf
        <button class="btn-buy" type="submit">Beli</button>
    </form>
    <form action="{{ route('cart.add', $product) }}" method="POST" style="margin-left:8px">
      @csrf
      <button class="cart-btn" type="submit"><i class="bi bi-cart-fill"></i></button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
