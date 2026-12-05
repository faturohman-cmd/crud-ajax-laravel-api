<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Login - Laravel Security</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex align-items-center min-vh-100"><div class="container"><div class="row justify-content-center"><div class="col-md-5">
<div class="card shadow border-0"><div class="card-header bg-primary text-white text-center py-3"><h5 class="mb-0">Authentication & Security Laravel</h5></div>
<div class="card-body p-4">@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ url('/login') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<button type="submit" class="btn btn-primary w-100">Login (CSRF & Anti Brute-Force)</button></form>
<div class="mt-3 text-center"><a href="{{ url('/register') }}">Belum punya akun? Daftar</a></div><hr>
<div class="small bg-light p-2 rounded border"><strong>Akun Uji:</strong><br>Admin: <code>admin@unpam.ac.id</code> | Pass: <code>password123</code><br>Mahasiswa: <code>faturohman@unpam.ac.id</code> | Pass: <code>password123</code></div>
</div></div></div></div></div></body></html>