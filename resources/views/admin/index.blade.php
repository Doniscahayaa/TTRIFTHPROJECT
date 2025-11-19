@extends('admin.layout')

@section('content')
  <style>
    /* Vertical stacked product list */
    .product-list { display:flex; flex-direction:column; gap:12px; }
    .prod-card { border:1px solid #eee; border-radius:14px; background:#fff; display:flex; gap:14px; padding:10px; }
    .prod-thumb-wrap { width:120px; flex-shrink:0; border-radius:10px; background:#f6f6f6; display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .prod-thumb-wrap img { max-width:100%; max-height:100%; object-fit:cover; }
    .prod-info { flex:1; display:flex; flex-direction:column; }
    .prod-title { font-size:.85rem; font-weight:700; margin:0 0 4px; }
    .prod-price { font-size:.8rem; font-weight:700; color:#681a2b; margin-bottom:6px; }
    .prod-meta { font-size:.6rem; color:#555; margin-bottom:4px; display:flex; gap:6px; flex-wrap:wrap; }
    .prod-meta span { background:#f1f1f1; padding:2px 6px; border-radius:8px; }
    .prod-actions { display:flex; gap:6px; margin-top:auto; }
  .prod-actions .btn-action { width:70px; height:36px; padding:0; display:flex; align-items:center; justify-content:center; font-size:14px; }
  .prod-actions .btn-action i { font-size:18px; }
    .prod-add { border:2px dashed #c7c7c7; border-radius:14px; background:#fafafa; padding:24px 16px; text-align:center; cursor:pointer; transition:.15s; }
    .prod-add:hover { background:#f0f0f0; border-color:#999; }
    .prod-add i { font-size:32px; margin-bottom:6px; color:#681a2b; }
    .toolbar { position:sticky; top:0; background:#fff; z-index:20; padding-top:4px; padding-bottom:6px; }
    .btn-maroon { background:#681a2b; color:#fff; border:none; }
    .btn-maroon:hover, .btn-maroon:focus { background:#531321; }
    @media (max-width: 576px){ .prod-card { flex-direction:column; } .prod-thumb-wrap { width:100%; height:160px; } }
  </style>

  <div class="toolbar mb-2">
    <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 align-items-center">
      <div class="col-12 col-md-6">
        <input type="search" name="q" value="{{ $q ?? request('q') }}" class="form-control" placeholder="Cari produk...">
      </div>
      <div class="col-auto">
        <button class="btn btn-maroon"><i class="bi bi-search me-1"></i>Cari</button>
      </div>
      <div class="col text-end">
        <a class="btn btn-success" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
      </div>
    </form>
  </div>

  @if((method_exists($products,'count') ? $products->count() : count($products)) === 0)
    <div class="alert alert-secondary">Belum ada produk. Klik "Tambah" untuk membuat produk baru.</div>
  @else
    <div class="product-list" aria-label="Daftar produk (vertikal)">
      <a class="prod-add text-decoration-none" href="{{ route('admin.products.create') }}" aria-label="Tambah produk baru">
        <i class="bi bi-plus-circle"></i>
        <div style="font-size:.75rem;font-weight:600;color:#681a2b;">Tambah Produk</div>
      </a>
      @foreach($products as $p)
        <div class="prod-card">
          <div class="prod-thumb-wrap">
            @if($p->gambar)
              <img src="{{ \Illuminate\Support\Facades\Storage::url($p->gambar) }}" alt="{{ $p->nama_produk }}">
            @else
              <span class="text-muted" style="font-size:.7rem;">No Image</span>
            @endif
          </div>
          <div class="prod-info">
            <div class="prod-title" title="{{ $p->nama_produk }}">{{ $p->nama_produk }}</div>
            <div class="prod-price">Rp {{ number_format($p->harga,0,',','.') }}</div>
            <div class="prod-meta">
              <span>Stok: {{ $p->stock ?? 0 }}</span>
              <span>Terjual: {{ $p->sold ?? 0 }}</span>
              @php $cg = \Illuminate\Support\Facades\Schema::hasColumn('products','category_group') ? $p->category_group : null; $cs = \Illuminate\Support\Facades\Schema::hasColumn('products','category_sub') ? $p->category_sub : null; @endphp
              @if($cg)<span>{{ $cg }}</span>@endif
              @if($cs)<span>{{ $cs }}</span>@endif
            </div>
            <div class="prod-actions">
              <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-outline-secondary btn-action" title="Edit" aria-label="Edit produk"><i class="bi bi-pencil"></i></a>
              <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger btn-action" title="Hapus" aria-label="Hapus produk"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <div class="mt-3">
      @if(method_exists($products, 'links'))
        {{ $products->links() }}
      @endif
    </div>
  @endif
@endsection
