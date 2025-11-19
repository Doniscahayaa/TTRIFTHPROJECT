
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - @yield('title', 'Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root { --maroon:#681a2b; --maroon-dark:#531321; --text:#222; --muted:#6c757d; --bg:#fff; }
    body { min-height: 100vh; background: var(--bg); color: var(--text); }
    .sidebar { width: 240px; min-height: 100vh; background: #f8f9fa; border-right: 1px solid #e9ecef; }
    .sidebar .logo { text-align: center; padding: 8px 0 16px; border-bottom: 1px solid #e9ecef; margin-bottom: 12px; }
    .sidebar .logo img { height: 44px; }
    .sidebar .nav-link { display:flex; align-items:center; justify-content:space-between; color:#333; border-radius:8px; }
    .sidebar .nav-link .label { display:flex; align-items:center; gap:8px; }
    .sidebar .nav-link .bi { font-size:18px; color:#6c757d; }
    .sidebar .nav-link.active, .sidebar .nav-link:hover { background:#eef0f2; color:#111; }
    .content-area { flex:1; padding: 16px; }
    .btn-maroon { background: var(--maroon); color:#fff; border:none; }
    .btn-maroon:hover, .btn-maroon:focus { background: var(--maroon-dark); color:#fff; }
  </style>
</head>
<body>
  @php
    $unread = 0;
    try {
      if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
        $unread = \App\Models\Notification::where('is_read', false)->count();
      }
    } catch (\Throwable $e) { $unread = 0; }
  @endphp

  <div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column">
      <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="TTRIFTH" />
      </div>

      <nav class="flex-grow-1">
        <ul class="nav flex-column gap-1">
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
              <span class="label"><i class="bi bi-box-seam"></i> <span>Dashboard</span></span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('admin.notifications')) active @endif" href="{{ route('admin.notifications') }}">
              <span class="label"><i class="bi bi-bell-fill"></i> <span>Notifikasi</span></span>
              @if($unread > 0)
                <span class="badge text-bg-danger">{{ $unread }}</span>
              @endif
            </a>
          </li>
        </ul>
      </nav>

      <div class="mt-auto">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <span class="label"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></span>
        </a>
      </div>
    </aside>

    <main class="content-area">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="m-0">Admin Panel</h4>
        <div class="text-muted small">Selamat datang, {{ Auth::user()->name ?? 'Admin' }}</div>
      </div>

      @if(session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
      @endif
      @if(session('info'))
        <div class="alert alert-info py-2">{{ session('info') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger py-2">{{ session('error') }}</div>
      @endif

      @yield('content')
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
