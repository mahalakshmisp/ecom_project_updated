<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - grabbasket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f3f4f6; }
        .card { border:none; border-radius:16px; box-shadow:0 6px 18px rgba(35,47,62,.08); }
        .brand { color:#ff9900; font-weight:700; letter-spacing:1px; }
        .btn-primary { background:#ff9900; border-color:#ff9900; color:#232f3e; font-weight:600; }
        .btn-primary:hover { background:#232f3e; border-color:#232f3e; color:#ff9900; }
        a { color:#232f3e; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="text-center mb-4">
                    <a href="/" class="text-decoration-none brand h3">grabbasket</a>
                </div>
                <div class="card p-4 p-md-5">
                    <h5 class="mb-3 text-center">Create your account</h5>
                    <form method="POST" action="{{ route('register') }}" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="username">
                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone') }}" required autocomplete="tel">
                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="sex" class="form-label">Gender</label>
                                <select id="sex" name="sex" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('sex') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('sex') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('sex') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('sex') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label">Register As</label>
                                <select id="role" name="role" class="form-select" required>
                                    <option value="">Select Role</option>
                                    <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>Seller</option>
                                    <option value="buyer" {{ old('role') == 'buyer' ? 'selected' : '' }}>Buyer</option>
                                </select>
                                @error('role') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="billing_address" class="form-label">Billing Address</label>
                                <input id="billing_address" type="text" class="form-control" name="billing_address" value="{{ old('billing_address') }}" required>
                                @error('billing_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="state" class="form-label">State</label>
                                <input id="state" type="text" class="form-control" name="state" value="{{ old('state') }}" required>
                                @error('state') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="city" class="form-label">City</label>
                                <input id="city" type="text" class="form-control" name="city" value="{{ old('city') }}" required>
                                @error('city') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="pincode" class="form-label">Pincode</label>
                                <input id="pincode" type="text" class="form-control" name="pincode" value="{{ old('pincode') }}" required>
                                @error('pincode') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password">
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                @error('password_confirmation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('login') }}" class="small">Already registered? Login</a>
                            <button type="submit" class="btn btn-primary">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
