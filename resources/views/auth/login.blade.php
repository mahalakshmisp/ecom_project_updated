<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - grabbasket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f3f4f6; }
        .card { border:none; border-radius:16px; box-shadow:0 6px 18px rgba(35,47,62,.08); }
        .brand { color:#ff9900; font-weight:700; letter-spacing:1px; }
        .btn-primary { background:#ff9900; border-color:#ff9900; color:#232f3e; font-weight:600; }
        .btn-primary:hover { background:#232f3e; border-color:#232f3e; color:#ff9900; }
        a { color:#232f3e; }
    </style>
        @php /* Custom Bootstrap UI; removed Laravel Breeze default design */ @endphp
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <a href="/" class="text-decoration-none brand h3">grabbasket</a>
                </div>
                <div class="card p-4 p-md-5">
                    @if (session('status'))
                        <div class="alert alert-info">{{ session('status') }}</div>
                    @endif
                    <h5 class="mb-3 text-center">Login to your account</h5>
                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label d-block">Login as</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="role_buyer" value="buyer" {{ old('role', 'buyer') == 'buyer' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_buyer">Buyer</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="role_seller" value="seller" {{ old('role') == 'seller' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_seller">Seller</label>
                                </div>
                            </div>
                            @error('role') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="login" class="form-label">Email or Phone</label>
                            <input type="text" class="form-control" id="login" name="login" value="{{ old('login') }}" required autocomplete="username" autofocus>
                            @error('login') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                            <label class="form-check-label" for="remember_me">Remember me</label>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            @if (Route::has('password.request'))
                                <a class="small" href="{{ route('password.request') }}">Forgot your password?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Log in</button>
                    </form>
                    @if (Route::has('register'))
                    <div class="text-center mt-3">
                        <span class="text-muted small">New user?</span>
                        <a class="ms-1" href="{{ route('register') }}">Register here</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
