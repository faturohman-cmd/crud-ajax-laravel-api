<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 Akses Ditolak - Authorization</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container text-center">
        <div class="card shadow border-0 mx-auto" style="max-width: 500px;">
            <div class="card-body p-5">
                <h1 class="display-4 text-danger fw-bold">403</h1>
                <h5 class="mb-3">Akses Ditolak (Authorization)</h5>
                <p class="text-muted">Role Anda <strong>{{ $currentRole }}</strong> tidak memiliki izin mengakses halaman khusus <strong>{{ $requiredRole }}</strong>.</p>
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>