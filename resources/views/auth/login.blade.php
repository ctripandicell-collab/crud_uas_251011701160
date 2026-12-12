<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Data Hewan Peliharaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height:100vh; display:flex; align-items:center; justify-content:center;
               background:linear-gradient(135deg,#0d6efd 0%,#6610f2 100%); }
        .login-card { width:100%; max-width:400px; border:0; border-radius:16px; }
    </style>
</head>
<body>
<div class="card login-card shadow-lg p-4 m-3">
    <h3 class="text-center text-primary mb-1">Login</h3>
    <p class="text-center text-muted mb-4">Rekayasa Web | SI UNPAM<br><small>Wahyudin &mdash; 251011701160</small></p>

    <form method="POST" action="{{ route('login.process') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" autofocus
                   class="form-control @error('username') is-invalid @enderror">
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary w-100">Login</button>
        <a href="{{ route('home') }}" class="btn btn-link w-100 mt-2">&larr; Kembali ke Beranda</a>
    </form>
</div>
</body>
</html>
