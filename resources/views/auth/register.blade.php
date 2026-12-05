<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Register - Bcrypt Hashing</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex align-items-center min-vh-100"><div class="container"><div class="row justify-content-center"><div class="col-md-5">
<div class="card shadow border-0"><div class="card-header bg-dark text-white text-center py-3"><h5 class="mb-0">Registrasi Pengguna (Bcrypt Hashing)</h5></div>
<div class="card-body p-4"><form method="POST" action="{{ url('/register') }}">@csrf
<div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror"></div>
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror"></div>
<div class="mb-3"><label class="form-label">Role</label><select name="role" class="form-select"><option value="mahasiswa">Mahasiswa</option><option value="admin">Admin</option></select></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror"></div>
<div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
<button type="submit" class="btn btn-dark w-100">Daftar</button></form>
<div class="mt-3 text-center"><a href="{{ url('/login') }}">Kembali ke Login</a></div>
</div></div></div></div></div></body></html>