<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Authorization & Password Hashing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow border-0">
            <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                <span class="fw-bold">Halaman Khusus Admin (Middleware role:admin)</span>
                <a href="{{ url('/dashboard') }}" class="btn btn-sm btn-dark">Kembali ke Dashboard</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead class="table-light"><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Password Terenkripsi (Bcrypt Hash)</th></tr></thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr><td>{{ $user->id }}</td><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="badge bg-primary">{{ $user->role }}</span></td><td><code class="small">{{ $user->password }}</code></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>