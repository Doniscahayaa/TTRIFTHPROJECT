<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TTRIFTH - Sign In</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --maroon: #681a2b;
    }
    body {
      background-color: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      font-family: 'Courier New', Courier, monospace;
    }
    .card {
      border: none;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 360px;
      padding: 25px;
      border-radius: 10px;
    }
    .logo {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .logo img {
      width: 180px;
      height: auto;
    }
    .form-control:focus {
      border-color: var(--maroon);
      box-shadow: 0 0 0 0.15rem rgba(104,26,43,0.2);
    }
    .btn-maroon {
      background-color: var(--maroon);
      border-color: var(--maroon);
      color: #fff;
    }
    .btn-maroon:hover {
      background-color: #531321;
      border-color: #531321;
    }
    hr {
      border: 0.5px solid #333;
    }
    .toggle-password {
      border: none;
      background: transparent;
      color: var(--maroon);
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="logo">
      <img src="{{ asset('images/logo.png') }}" alt="TTRIFTH Logo">
    </div>

    <h2 class="text-center mb-4 fw-bold" style="color:#111;">Sign In</h2>

    @if(session('error'))
      <div class="alert alert-danger text-center py-1">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success text-center py-1">{{ session('success') }}</div>
    @endif

    <form id="signinForm" action="{{ route('login') }}" method="POST">
      @csrf

      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>

      <div class="mb-3 position-relative">
        <div class="input-group">
          <input type="password" name="password" class="form-control" placeholder="Password" id="password" required>
          <button class="toggle-password input-group-text" type="button">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <hr class="my-3">

      <p class="text-center small">
        Don’t have an account?
        <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color:var(--maroon)">Sign up</a>
      </p>

      <button type="submit" class="btn btn-maroon w-100 rounded-3 py-2 mt-2">Sign In</button>
    </form>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Toggle password visibility (Bootstrap Icons)
    document.querySelectorAll('.toggle-password').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = btn.closest('.input-group').querySelector('input');
        const icon = btn.querySelector('i');

        if (input.type === 'password') {
          input.type = 'text';
          icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
          input.type = 'password';
          icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
      });
    });
  </script>
</body>
</html>
