<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Clean Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>body { background: linear-gradient(135deg, #c8a980, #4a3728); min-height: 100vh; }</style>
</head>
<body>
<div class="container">
    <div class="card auth-card p-4">
        <div class="text-center mb-3">
            <h2 class="brand-font">☕ Clean Coffee</h2>
            <p class="text-muted">Login Admin</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control rounded" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control rounded" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-fitsu w-100 py-2 fw-bold">Login</button>
        </form>
        <p class="text-center small text-muted mt-3 mb-0">
            <a href="{{ route('home') }}" class="text-decoration-underline">← Kembali ke toko</a>
        </p>
    </div>
</div>
</body>
</html>
