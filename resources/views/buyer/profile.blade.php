<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TTRIFTH - Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--maroon:#681a2b;--green:#06b44e}
    body{background:#fff;color:#222}
    .app-header{padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
    .logo img{height:44px}
    .profile-band{background:var(--maroon);color:#fff;padding:18px 16px;display:flex;gap:12px;align-items:center}
    .avatar{width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;font-size:34px;overflow:hidden}
    .avatar img{width:100%;height:100%;object-fit:cover;border-radius:50%}
    .user-name{font-weight:700;font-size:18px}
    .user-email{font-size:12px;opacity:0.9}
    .page-wrap{padding-bottom:120px}
    .nav-tabs .nav-link{font-size:13px;font-weight:600}
    .section-title{font-weight:700;font-size:13px;letter-spacing:.5px;margin-bottom:6px}
    .mini-label{font-size:11px;font-weight:600;color:#555;text-transform:uppercase}
    .order-card{background:#f5f5f5;border-radius:10px;padding:10px;margin-bottom:10px}
    .order-items{font-size:11px;color:#555;white-space:pre-line}
    .btn-maroon{background:var(--maroon);color:#fff;border:none}
    .btn-maroon:hover{background:#531321;color:#fff}
    .bottom-nav{position:fixed;left:0;right:0;bottom:0;background:var(--maroon);height:64px;display:flex;align-items:center;justify-content:space-around;z-index:2000;box-shadow:0 -4px 12px rgba(0,0,0,.12)}
    .bottom-nav a{color:#fff;text-decoration:none;font-size:20px}
    .flash-wrap{padding:8px 16px}
  </style>
</head>
<body>

  <header class="app-header">
    <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="TTRIFTH"></div>
    @include('partials.topmenu')
  </header>

  <main class="page-wrap">
    <section class="profile-band">
      <div class="avatar">
        @if($user->avatar)
          <img src="{{ \Illuminate\Support\Facades\Storage::url($user->avatar) }}" alt="avatar">
        @else
          <i class="bi bi-person-circle"></i>
        @endif
      </div>
      <div>
        <div class="user-name">{{ $user->name }}</div>
        <div class="user-email">{{ $user->email }}</div>
        @if($user->phone)<div style="font-size:12px;opacity:.85">Telp: {{ $user->phone }}</div>@endif
      </div>
    </section>

    <div class="flash-wrap">
      @if(session('success'))<div class="alert alert-success py-2 mb-2">{{ session('success') }}</div>@endif
      @if(session('error'))<div class="alert alert-danger py-2 mb-2">{{ session('error') }}</div>@endif
    </div>

    <div class="container-fluid pt-2">
      <ul class="nav nav-tabs" id="profTabs" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Ringkasan</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#editinfo" type="button" role="tab">Edit Profil</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#address" type="button" role="tab">Alamat</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">Password</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#avatar" type="button" role="tab">Avatar</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">Pesanan</button></li>
      </ul>

      <div class="tab-content pt-3 small">
        <!-- Overview -->
        <div class="tab-pane fade show active" id="overview" role="tabpanel">
          <div class="section-title">INFORMASI</div>
          <div class="row g-2">
            <div class="col-12 col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <div class="mini-label mb-1">Nama</div>
                <div>{{ $user->name }}</div>
                <div class="mini-label mt-3 mb-1">Email</div>
                <div>{{ $user->email }}</div>
                <div class="mini-label mt-3 mb-1">Role</div>
                <div>{{ $user->role }}</div>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <div class="mini-label mb-1">Alamat</div>
                <div>{{ $user->address ?? 'Belum diisi' }}</div>
                <div class="mini-label mt-3 mb-1">Telp</div>
                <div>{{ $user->phone ?? 'Belum diisi' }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Edit Info -->
        <div class="tab-pane fade" id="editinfo" role="tabpanel">
          <form method="POST" action="{{ route('buyer.profile.update') }}" class="card p-3 border-0 shadow-sm" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
              <label class="form-label">Nama</label>
              <input class="form-control" name="name" value="{{ $user->name }}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Telepon</label>
              <input class="form-control" name="phone" value="{{ $user->phone }}" placeholder="08xxx">
            </div>
            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <textarea class="form-control" name="address" rows="2" placeholder="Alamat lengkap">{{ $user->address }}</textarea>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-maroon">Simpan</button>
              <button type="reset" class="btn btn-outline-secondary">Reset</button>
            </div>
          </form>
        </div>

        <!-- Address (same form simplified) -->
        <div class="tab-pane fade" id="address" role="tabpanel">
          <form method="POST" action="{{ route('buyer.profile.update') }}" class="card p-3 border-0 shadow-sm">
            @csrf
            <div class="mb-2">
              <label class="form-label">Alamat</label>
              <textarea class="form-control" name="address" rows="3" placeholder="Masukkan alamat">{{ $user->address }}</textarea>
            </div>
            <div class="mb-2">
              <label class="form-label">Telepon</label>
              <input class="form-control" name="phone" value="{{ $user->phone }}" placeholder="08xxx">
            </div>
            <input type="hidden" name="name" value="{{ $user->name }}">
            <input type="hidden" name="email" value="{{ $user->email }}">
            <button class="btn btn-maroon">Perbarui Alamat</button>
          </form>
        </div>

        <!-- Password -->
        <div class="tab-pane fade" id="password" role="tabpanel">
          <form method="POST" action="{{ route('buyer.profile.password') }}" class="card p-3 border-0 shadow-sm">
            @csrf
            <div class="mb-2">
              <label class="form-label">Password Lama</label>
              <input type="password" class="form-control" name="current_password" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Password Baru</label>
              <input type="password" class="form-control" name="new_password" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Konfirmasi Password Baru</label>
              <input type="password" class="form-control" name="new_password_confirmation" required>
            </div>
            <button class="btn btn-maroon">Ubah Password</button>
          </form>
        </div>

        <!-- Avatar -->
        <div class="tab-pane fade" id="avatar" role="tabpanel">
            <form method="POST" action="{{ route('buyer.profile.avatar') }}" enctype="multipart/form-data" class="card p-3 border-0 shadow-sm">
              @csrf
              <div class="mb-3">
                <label class="form-label">Unggah Avatar</label>
                <input type="file" name="avatar" class="form-control" accept="image/*" required>
              </div>
              <button class="btn btn-maroon">Upload</button>
            </form>
            @if($user->avatar)
              <div class="mt-3"><img src="{{ \Illuminate\Support\Facades\Storage::url($user->avatar) }}" width="100" class="rounded-circle" alt="Current Avatar"></div>
            @endif
        </div>

        <!-- Orders -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
          @if($orders->isEmpty())
            <div class="alert alert-secondary">Belum ada pesanan.</div>
          @else
            @foreach($orders as $o)
              <div class="order-card">
                <div class="d-flex justify-content-between align-items-center">
                  <strong><a href="{{ route('buyer.invoice', $o->code) }}" class="text-decoration-none">#{{ $o->code }}</a></strong>
                  <span class="badge bg-maroon" style="background:#681a2b">Rp {{ number_format($o->total,0,',','.') }}</span>
                </div>
                <div class="order-items mt-2">
                  @foreach($o->items as $it)
                    - {{ $it->nama_produk }} (x{{ $it->qty }})\n
                  @endforeach
                </div>
                <div style="font-size:11px" class="mt-1 text-muted">{{ $o->created_at->format('d M Y H:i') }}</div>
                <div style="font-size:11px" class="mt-1">Alamat: {{ $o->address ?? 'Tidak tersedia' }}</div>
              </div>
            @endforeach
          @endif
        </div>
      </div>

      <div class="mt-4">
        <form action="{{ route('logout') }}" method="POST">@csrf <button class="btn btn-outline-danger w-100">Logout</button></form>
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
