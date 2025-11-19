<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TTRIFTH - Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e}
    body{background:#fff}
    .app-header{padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:44px}
    .search-box{padding:12px}
    .search-input{border-radius:999px;border:2px solid var(--maroon);padding:8px 12px 8px 40px;width:100%;background:#fff}
    .search-wrap{position:relative}
    .search-wrap .bi{position:absolute;left:20px;top:50%;transform:translateY(-50%);color:#6c6c6c}
    .products-grid{padding:10px}
    .prod-card{background:#f0f0f0;border-radius:12px;padding:10px;margin-bottom:12px}
    .prod-thumb{background:#fff;border-radius:8px;padding:12px;display:flex;align-items:center;justify-content:center;height:110px}
    .prod-thumb img{max-height:86px;max-width:100%}
    .prod-price{font-weight:700;color:#333;margin-top:8px}
    .cat-chips{display:flex;gap:6px;flex-wrap:wrap;margin-top:6px}
    .chip{background:#6c2b36;color:#fff;border-radius:999px;padding:2px 8px;font-size:11px}
    .prod-name{font-weight:700;color:#111;margin-top:6px;font-size:14px}
    .prod-desc{font-size:12px;color:#666;margin-top:6px;min-height:34px}
    .prod-actions{display:flex;gap:8px;align-items:center;margin-top:8px}
    .btn-buy{background:var(--green);border:none;color:#fff;padding:6px 18px;border-radius:8px}
    .btn-cart{background:#6c2b36;border:none;color:#fff;padding:6px;border-radius:8px}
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
    <div class="search-box">
      <form method="GET" action="{{ route('buyer.search') }}">
        <div class="search-wrap">
          <i class="bi bi-search"></i>
          <input type="search" name="q" value="{{ $q ?? request('q') }}" class="search-input" placeholder="Cari produk...">
        </div>
      </form>
    </div>

    @if(isset($results) && $results instanceof \Illuminate\Contracts\Pagination\Paginator && $results->count())
      <div class="products-grid row row-cols-2 g-2">
        @foreach($results as $p)
          <div class="col">
            <div class="prod-card">
              <a class="text-decoration-none text-dark" href="{{ route('buyer.product', $p) }}">
                <div class="prod-thumb">
                  @if($p->gambar)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($p->gambar) }}" alt="{{ $p->nama_produk }}">
                  @else
                    <span class="text-muted" style="font-size:.8rem;">No Image</span>
                  @endif
                </div>
                <div class="prod-name">{{ $p->nama_produk }}</div>
                <div class="prod-price">Rp {{ number_format($p->harga,0,',','.') }}</div>
                @php $cg = \Illuminate\Support\Facades\Schema::hasColumn('products','category_group') ? ($p->category_group ?? null) : null; $cs = \Illuminate\Support\Facades\Schema::hasColumn('products','category_sub') ? ($p->category_sub ?? null) : null; @endphp
                @if($cg || $cs)
                  <div class="cat-chips">
                    @if($cg)<span class="chip">{{ $cg }}</span>@endif
                    @if($cs)<span class="chip" style="background:#0d6efd">{{ $cs }}</span>@endif
                  </div>
                @endif
              </a>
              <div class="prod-actions">
                <form action="{{ route('buy.now', $p) }}" method="POST">@csrf <button class="btn-buy">Beli</button></form>
                <form action="{{ route('cart.add', $p) }}" method="POST">@csrf <button class="btn-cart"><i class="bi bi-cart"></i></button></form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-2 mb-5">
        {{ $results->links() }}
      </div>
    @elseif(isset($q) && $q)
      <div class="px-3 text-muted">Tidak ada hasil untuk "{{ $q }}"</div>
    @else
      <div class="px-3 text-muted">Cari produk yang kamu mau...</div>
    @endif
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
