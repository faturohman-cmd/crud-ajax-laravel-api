<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Panel Admin - Hashing & Role</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5"><div class="card shadow border-0">
<div class="card-header bg-warning d-flex justify-content-between align-items-center"><span class="fw-bold">Panel Khusus Admin (Authorization)</span><a href="{{ url('/dashboard') }}" class="btn btn-sm btn-dark">Kembali</a></div>
<div class="card-body"><table class="table table-bordered"><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Password Terenkripsi (Bcrypt)</th></tr></thead>
<tbody>@foreach($users as $u)<tr><td>{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge bg-primary">{{ $u->role }}</span></td><td><code class="small">{{ $u->password }}</code></td></tr>@endforeach</tbody></table></div></div></div></body></html>