<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout - TTRIFTH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e}
    body{background:#fff;color:#222}
    .app-header{padding:8px 12px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:36px}
    .card{border-radius:12px;padding:12px;background:#f8f8f8}
    .product-row{display:flex;gap:12px;align-items:center;padding:12px;background:#fff;border-radius:8px}
    .thumb{width:84px;height:84px;background:#fff;border-radius:8px;display:flex;align-items:center;justify-content:center}
    .thumb img{max-width:80px;max-height:80px}
    .rincian{padding:12px}
    .btn-order{background:#06b44e;border:none;color:#fff;padding:12px;border-radius:8px;font-weight:800}
  </style>
</head>
<body>
  <header class="app-header">
    <div class="logo"><a href="{{ route('buyer.home') }}">&larr; Back</a></div>
    <div><strong>Checkout</strong></div>
    @include('partials.topmenu')
  </header>

  <main class="container-fluid p-3">
    @php $total = 0; $shipping = 30000; @endphp
    @if(empty($cart))
      <div class="alert alert-secondary">Keranjang kosong.</div>
    @else
      @foreach($cart as $item)
        @php $subtotal = $item['harga'] * $item['qty']; $total += $subtotal; @endphp
        <div class="card mb-2">
          <div class="product-row">
            <div class="thumb">
              @if(!empty($item['gambar']))
                <img src="{{ \Illuminate\Support\Facades\Storage::url($item['gambar']) }}" alt="{{ $item['nama_produk'] }}">
              @endif
            </div>
            <div>
              <div style="font-weight:700">{{ $item['nama_produk'] }}</div>
              <div style="font-size:13px;color:#666">Rp {{ number_format($subtotal,0,',','.') }}</div>
            </div>
          </div>
        </div>
      @endforeach

      <div class="card mb-2">
        <div class="rincian">
          <h6>Rincian Pembayaran</h6>
          <div class="d-flex justify-content-between"><div>Subtotal</div><div>Rp {{ number_format($total,0,',','.') }}</div></div>
          <div class="d-flex justify-content-between"><div>Ongkos Kirim</div><div>Rp {{ number_format($shipping,0,',','.') }}</div></div>
          <div class="d-flex justify-content-between"><div>Total Pembayaran</div><div><strong>Rp {{ number_format($total + $shipping,0,',','.') }}</strong></div></div>
        </div>
      </div>

      <div class="card mb-2">
        <div class="rincian">
          <h6>Detail Pengiriman</h6>
          <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="mb-2">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" value="{{ $user->name ?? '' }}" disabled>
            </div>
            <div class="mb-2">
              <label class="form-label">No. Telepon</label>
              <input type="text" class="form-control" value="{{ $user->phone ?? '' }}" disabled>
            </div>
            <div class="mb-2">
              <label class="form-label">Alamat Pengiriman</label>
              @php
                $addr = '';
                if(isset($user)){
                  $parts = [];
                  if(!empty($user->name)) $parts[] = $user->name;
                  if(!empty($user->address)) $parts[] = $user->address;
                  if(!empty($user->phone)) $parts[] = 'Telp: '.$user->phone;
                  $addr = implode(' - ', $parts);
                }
              @endphp
              <textarea name="address" class="form-control" rows="3" placeholder="Lengkapi alamat di Profil Anda">{{ $addr }}</textarea>
              <div class="form-text">Ubah alamat di halaman Profil jika ada yang perlu diperbarui.</div>
            </div>
            <button class="btn-order w-100">PESAN</button>
          </form>
        </div>
      </div>
    @endif
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
