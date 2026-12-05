<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Dashboard Keamanan Laravel - Pertemuan 13</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><nav class="navbar navbar-dark bg-primary shadow-sm mb-4"><div class="container">
<span class="navbar-brand fw-semibold">Sistem Informasi Aman (Laravel Security)</span>
<div class="d-flex align-items-center gap-2"><span class="badge bg-light text-dark">{{ Auth::user()->name }} ({{ strtoupper(Auth::user()->role) }})</span>
<a href="{{ url('/admin/panel') }}" class="btn btn-sm btn-warning">Panel Admin</a>
<form method="POST" action="{{ url('/logout') }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-danger">Logout</button></form></div></div></nav>
<div class="container">@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="row g-4"><div class="col-md-4"><div class="card shadow-sm border-0"><div class="card-header bg-white fw-semibold">Input Data (CSRF + Validasi + Anti-XSS)</div>
<div class="card-body"><form method="POST" action="{{ url('/mahasiswa') }}">@csrf
<div class="mb-3"><label class="form-label">NIM</label><input type="text" name="nim" value="{{ old('nim') }}" class="form-control @error('nim') is-invalid @enderror" placeholder="251011701214">@error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Nama</label><input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror">@error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Catatan / Uji XSS</label><textarea name="komentar" rows="3" class="form-control @error('komentar') is-invalid @enderror" placeholder="<script>alert('XSS')</script>">{{ old('komentar') }}</textarea>@error('komentar')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<button type="submit" class="btn btn-primary w-100">Simpan Data Aman</button></form></div></div></div>
<div class="col-md-8"><div class="card shadow-sm border-0 mb-3"><div class="card-header bg-white fw-semibold">Pencarian Anti SQL Injection (Eloquent ORM)</div>
<div class="card-body"><form method="GET" action="{{ url('/dashboard') }}" class="d-flex gap-2">
<input type="text" name="search" value="{{ $keyword ?? '' }}" class="form-control" placeholder="Cari NIM/Nama atau coba: ' OR '1'='1">
<button type="submit" class="btn btn-dark">Cari</button><a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary">Reset</a></form></div></div>
<div class="card shadow-sm border-0"><div class="card-header bg-white fw-semibold">Daftar Mahasiswa (Output Escaping XSS)</div>
<div class="card-body p-0"><table class="table table-striped mb-0 align-middle"><thead class="table-light"><tr><th class="ps-3">No</th><th>NIM</th><th>Nama</th><th>Catatan (Anti-XSS)</th><th>Aksi</th></tr></thead>
<tbody>@forelse($mahasiswas as $i => $m)<tr><td class="ps-3">{{ $i+1 }}</td><td>{{ $m->nim }}</td><td>{{ $m->nama }}</td><td>{{ $m->komentar }}</td>
<td>@if(Auth::user()->role === 'admin')<form method="POST" action="{{ url('/mahasiswa/'.$m->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>@else<span class="badge bg-secondary">Hanya Admin</span>@endif</td></tr>
@empty<tr><td colspan="5" class="text-center py-3 text-muted">Data tidak ditemukan.</td></tr>@endforelse</tbody></table></div></div></div></div></div></body></html>