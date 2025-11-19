<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TTRIFTH - Beranda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e;--chip:#6c2b36}
    body{background:#fff;color:#222}
    .app-header{padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:44px}
    .hero{background:linear-gradient(135deg,#681a2b,#ffddcf);border-radius:16px;margin:12px;position:relative;min-height:120px;color:#fff;overflow:hidden}
    .hero .inner{padding:18px}
    .badge-sale{background:#ff2e63;color:#fff;border-radius:8px;font-weight:700;padding:2px 6px;font-size:12px}
    .section-title{font-weight:800;margin:14px 12px 8px}
    .cat-strip{display:grid;grid-template-columns:repeat(6,1fr);gap:10px;padding:0 12px}
    .cat-item{background:#f5f5f5;border-radius:12px;padding:10px;text-align:center}
    .cat-icon{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#fff;margin:0 auto 6px;font-size:22px}
    .cat-name{font-size:12px;line-height:1.1}
    .h-scroll{overflow:auto;padding-bottom:6px}
    .h-row{display:flex;gap:10px;padding:0 12px}
    .flash-card{min-width:160px;background:#fff;border:1px solid #eee;border-radius:12px}
    .thumb{background:#fff;border-bottom:1px solid #eee;border-radius:12px 12px 0 0;height:120px;display:flex;align-items:center;justify-content:center}
    .thumb img{max-height:90px;max-width:100%}
    .price{font-weight:800;color:#111}
    .strike{color:#999;text-decoration:line-through;font-size:12px}
    .chip{background:var(--chip);color:#fff;border-radius:999px;padding:2px 8px;font-size:11px}
    .prod-card{background:#f7f7f7;border-radius:12px;padding:10px}
    .prod-thumb{background:#fff;border-radius:8px;padding:10px;display:flex;align-items:center;justify-content:center;height:110px}
    .prod-thumb img{max-height:86px;max-width:100%}
    .prod-name{font-weight:700;color:#111;margin-top:6px;font-size:14px}
    .prod-price{font-weight:800;color:#333;margin-top:4px}
    .bottom-nav{position:fixed;left:0;right:0;bottom:0;background:var(--maroon);height:64px;display:flex;align-items:center;justify-content:space-around;z-index:2000;box-shadow:0 -4px 12px rgba(0,0,0,.12)}
    .bottom-nav a{color:#fff;text-decoration:none;font-size:20px}
    .page-wrap{padding-bottom:80px}
    @media(min-width:768px){.cat-strip{grid-template-columns:repeat(10,1fr)}.prod-thumb{height:160px}}
  </style>
</head>
<body>
  <header class="app-header">
    <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="TTRIFTH"></div>
    @include('partials.topmenu')
  </header>

  <main class="page-wrap">
    <!-- Hero / Banner -->
    <section class="hero">
      <div class="inner">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div class="badge-sale mb-2">Ekstra Diskon 15%</div>
            <h5 class="mb-1">Belanja Hemat di TTRIFTH</h5>
            <div class="small">Produk baru tiap hari, harga bersahabat</div>
          </div>
          <i class="bi bi-bag-check-fill" style="font-size:44px;opacity:.9"></i>
        </div>
      </div>
    </section>

    <!-- Categories -->
    <h5 class="section-title">Kategori</h5>
    <div class="cat-strip">
      @php
        $icons = [
          'Celana' => '👖', 'Pakaian' => '👕', 'Outerwear' => '🧥', 'Hijab' => '🧕', 'Gamis' => '👗',
          'Aksesoris' => '👜', 'Sepatu' => '👟', 'Tas' => '👜', 'Topi' => '🧢', 'Kecantikan' => '💄', 'Olahraga' => '🏃', 'Lainnya' => '🛍️'
        ];
      @endphp
      @forelse($categories as $cat)
        @php $icon = $icons[$cat] ?? '🛍️'; @endphp
        <div class="cat-item">
          <div class="cat-icon">{{ $icon }}</div>
          <div class="cat-name">{{ $cat }}</div>
        </div>
      @empty
        <div class="text-muted px-3">Kategori belum tersedia</div>
      @endforelse
    </div>

    <!-- Flash Sale -->
    <h5 class="section-title d-flex align-items-center">Flash Sale <span class="badge-sale ms-2">LIVE</span></h5>
    <div class="h-scroll">
      <div class="h-row">
        @foreach($flash as $p)
          <div class="flash-card">
            <div class="thumb">
              @if($p->gambar)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($p->gambar) }}" alt="{{ $p->nama_produk }}">
              @else
                <img src="{{ asset('images/cctv.jpeg') }}" alt="placeholder">
              @endif
            </div>
            <div class="p-2">
              <div class="price">Rp {{ number_format($p->harga,0,',','.') }}</div>
              <div class="d-flex align-items-center gap-2">
                <span class="strike">Rp {{ number_format($p->harga * 1.1,0,',','.') }}</span>
                <span class="badge bg-danger">-10%</span>
              </div>
              <a class="stretched-link" href="{{ route('buyer.product',$p) }}"></a>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Popular Products -->
    <h5 class="section-title">Produk Terlaris</h5>
    <div class="container-fluid">
      <div class="row g-2 px-2">
        @foreach($popular as $p)
          <div class="col-6 col-md-3">
            <div class="prod-card h-100">
              <div class="prod-thumb">
                @if($p->gambar)
                  <img src="{{ \Illuminate\Support\Facades\Storage::url($p->gambar) }}" alt="{{ $p->nama_produk }}">
                @else
                  <img src="{{ asset('images/cctv.jpeg') }}" alt="placeholder">
                @endif
              </div>
              <div class="prod-name">{{ $p->nama_produk }}</div>
              @php $cg = \Illuminate\Support\Facades\Schema::hasColumn('products','category_group') ? ($p->category_group ?? null) : null; $cs = \Illuminate\Support\Facades\Schema::hasColumn('products','category_sub') ? ($p->category_sub ?? null) : null; @endphp
              @if($cg || $cs)
                <div class="d-flex flex-wrap gap-1 mt-1">
                  @if($cg)<span class="chip">{{ $cg }}</span>@endif
                  @if($cs)<span class="chip" style="background:#0d6efd">{{ $cs }}</span>@endif
                </div>
              @endif
              <div class="prod-price">Rp {{ number_format($p->harga,0,',','.') }}</div>
              <div class="mt-2 d-flex gap-2">
                <form action="{{ route('cart.add', $p) }}" method="POST" class="m-0">@csrf<button class="btn btn-sm btn-dark" type="submit"><i class="bi bi-cart-fill"></i></button></form>
                <form action="{{ route('buy.now', $p) }}" method="POST" class="m-0 ms-auto">@csrf<button class="btn btn-sm btn-success" type="submit">Beli</button></form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Recommendations -->
    <h5 class="section-title">Rekomendasi</h5>
    <div class="container-fluid">
      <div class="row g-2 px-2">
        @foreach($recs as $p)
          <div class="col-6 col-md-3">
            <div class="prod-card h-100">
              <div class="prod-thumb">
                @if($p->gambar)
                  <img src="{{ \Illuminate\Support\Facades\Storage::url($p->gambar) }}" alt="{{ $p->nama_produk }}">
                @else
                  <img src="{{ asset('images/cctv.jpeg') }}" alt="placeholder">
                @endif
              </div>
              <div class="prod-name">{{ $p->nama_produk }}</div>
              <div class="prod-price">Rp {{ number_format($p->harga,0,',','.') }}</div>
              <a href="{{ route('buyer.product',$p) }}" class="stretched-link"></a>
            </div>
          </div>
        @endforeach
      </div>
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
