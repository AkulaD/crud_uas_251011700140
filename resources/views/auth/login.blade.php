<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In - Inventaris Lab SMKN 6</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light min-vh-100 d-flex align-items-center justify-content-center py-4 px-2">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5 bg-white">
                        <div class="text-center mb-4">
                            <div class="bg-primary text-white rounded-4 d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                                <i class="bi bi-pc-display-horizontal fs-3"></i>
                            </div>
                            <h1 class="h4 fw-bold text-primary mb-1">Sign In</h1>
                            <p class="text-secondary small mb-0">Inventaris Lab SMKN 6 Workspace</p>
                        </div>

                        @if(session('error'))
                            <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 d-flex align-items-center gap-2">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success border-0 rounded-3 small py-2 px-3 d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login.process') }}" method="POST" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold text-dark">Username atau Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-secondary">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" name="username" id="username" class="form-control bg-light border-start-0 @error('username') is-invalid @enderror" placeholder="Masukkan email atau username" value="{{ old('username') }}" required autofocus>
                                </div>
                                @error('username')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-secondary">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="password" id="password" class="form-control bg-light border-start-0 border-end-0 @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                                    <button type="button" class="btn bg-light border border-start-0 text-secondary" id="toggle-password" title="Show or Hide Password">
                                        <i class="bi bi-eye" id="toggle-icon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label small text-secondary" for="remember">Remember me</label>
                                </div>
                                <a href="{{ route('home') }}" class="small text-decoration-none fw-medium">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                                </a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                            </button>
                        </form>

                        <div class="mt-3 p-3 rounded-3 bg-light border small">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark">
                                    <i class="bi bi-info-circle text-primary me-1"></i> Akun Akses Admin
                                </span>
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill" id="fill-demo-account" style="font-size: 0.72rem;">
                                    Isi Otomatis
                                </button>
                            </div>
                            <div class="d-flex justify-content-between text-secondary mb-1">
                                <span>Email</span>
                                <code class="text-dark fw-semibold">admin@lab.com</code>
                            </div>
                            <div class="d-flex justify-content-between text-secondary">
                                <span>Password</span>
                                <code class="text-dark fw-semibold">admin123</code>
                            </div>
                        </div>

                        <div class="text-center mt-4 pt-3 border-top">
                            <span class="text-muted small fw-medium">Lab SMKN 6 &bull; Inventory System</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('toggle-password');
        const toggleIcon = document.getElementById('toggle-icon');
        const fillDemoBtn = document.getElementById('fill-demo-account');

        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        if (fillDemoBtn) {
            fillDemoBtn.addEventListener('click', function () {
                usernameInput.value = 'admin@lab.com';
                passwordInput.value = 'admin123';
            });
        }
    });
    </script>
</body>
</html>