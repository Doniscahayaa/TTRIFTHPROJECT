<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name', 'TTRIFTH') }} - Welcome</title>
    <style>
      html,body{height:100%;margin:0}
      body{background:#6b0f2b;display:flex;align-items:center;justify-content:center;font-family:system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial;color:#fff}
      .card{display:flex;flex-direction:column;align-items:center;gap:18px}
      .logo{font-weight:800;letter-spacing:2px;font-size:48px;font-family:Georgia, 'Times New Roman', serif}
      .buttons{display:flex;gap:12px}
      .btn{padding:8px 14px;border-radius:6px;border:1px solid rgba(255,255,255,0.25);background:transparent;color:#fff;text-decoration:none;font-weight:600}
      .btn.primary{background:transparent;border:1px solid rgba(255,255,255,0.35)}
      .btn.secondary{background:rgba(255,255,255,0.12)}
      @media(min-width:600px){.logo{font-size:72px}}
    </style>
  </head>
  <body>
    <main class="card" role="main" aria-labelledby="welcome-title">
        <div class="logo">
        <img src="{{ asset('images/image.png') }}" alt="TTRIFTH Logo">
        </div>
      <div class="buttons">
        <a href="{{ route('login') }}" class="btn primary" aria-label="Sign in">Sign in</a>
        <a href="{{ route('register') }}" class="btn secondary" aria-label="Sign up">Sign up</a>
      </div>
    </main>
  </body>
</html>
