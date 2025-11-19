<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TTRIFTH - Sign Up</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root { --maroon: #681a2b; }
    html, body { height: 100%; }
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Courier New", Courier, monospace;
      background: #fff;
      padding: 16px;
    }

    .card-sign {
      width: 100%;
      max-width: 380px;
      border: none;
      border-radius: 12px;
      padding: 22px;
      box-shadow: 0 6px 24px rgba(0,0,0,0.08);
    }

    .brand {
      display: flex;
      justify-content: center;
      margin-bottom: 14px;
    }

    .brand img { width: 180px; max-width: 60%; height: auto; }

    h2.title {
      text-align: center;
      margin-bottom: 18px;
      font-weight: 600;
      color: #111;
    }

    .form-control:focus {
      border-color: var(--maroon);
      box-shadow: 0 0 0 0.15rem rgba(104,26,43,0.12);
    }

    .btn-maroon {
      background: var(--maroon);
      border-color: var(--maroon);
      color: #fff;
    }
    .btn-maroon:hover { background: #531321; border-color: #531321; }

    .input-group-text.toggle {
      background: transparent;
      border: none;
      color: var(--maroon);
      cursor: pointer;
    }

    hr { border-color: #e6e6e6; }

    .small-note a {
      color: var(--maroon);
      font-weight: 600;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <div class="card card-sign">
    <div class="brand">
      <img src="{{ asset('images/logo.png') }}" alt="TTRIFTH Logo">
    </div>

    <h2 class="title">Sign Up</h2>

    @if(session('error'))
      <div class="alert alert-danger text-center py-1">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success text-center py-1">{{ session('success') }}</div>
    @endif

    <form id="signupForm" action="{{ route('register') }}" method="POST">
      @csrf

      <div class="mb-3">
        <input name="username" type="text" class="form-control rounded-2" placeholder="Username" required>
      </div>

      <div class="mb-3">
        <input name="email" type="email" class="form-control rounded-2" placeholder="Email" required>
      </div>

      <div class="mb-3">
        <div class="input-group">
          <input id="password1" name="password" type="password" class="form-control rounded-2" placeholder="Password" required>
          <button class="input-group-text toggle" type="button" data-target="password1" aria-label="Toggle password visibility">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <div class="mb-3">
        <div class="input-group">
          <input id="password2" name="password_confirmation" type="password" class="form-control rounded-2" placeholder="Confirm Password" required>
          <button class="input-group-text toggle" type="button" data-target="password2" aria-label="Toggle password visibility">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <hr />

      <p class="text-center small small-note mb-3">
        Already have an account? 
        <a href="{{ route('login') }}">Sign In</a>
      </p>

      <button type="submit" class="btn btn-maroon w-100 py-2 rounded-3">Sign Up</button>
    </form>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Toggle password visibility
    document.querySelectorAll('.toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-target');
        const input = document.getElementById(targetId);
        const icon = btn.querySelector('i');

        if (!input) return;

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
