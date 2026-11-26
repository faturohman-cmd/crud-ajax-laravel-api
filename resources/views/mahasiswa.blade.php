<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD AJAX Mahasiswa - Laravel RESTful API & Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-semibold">CRUD AJAX Mahasiswa (Laravel API + Bootstrap + MySQL)</span>
            <span id="apiStatus" class="badge bg-warning text-dark">Mengecek API...</span>
        </div>
    </nav>

    <div class="container">
        <div class="row g-4">
            <!-- Form Create dengan Validasi -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-semibold">Tambah Data Mahasiswa</div>
                    <div class="card-body">
                        <form id="formTambah" novalidate>
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" id="nim" class="form-control" placeholder="Contoh: 251011700893" required>
                                <div class="invalid-feedback">NIM wajib diisi (8-15 digit angka).</div>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                                <div class="invalid-feedback">Nama lengkap minimal 3 karakter.</div>
                            </div>
                            <div class="mb-3">
                                <label for="jurusan" class="form-label">Program Studi / Jurusan</label>
                                <input type="text" id="jurusan" class="form-control" placeholder="Contoh: Sistem Informasi" required>
                                <div class="invalid-feedback">Jurusan wajib diisi.</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Read, Update, Delete tanpa Reload -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Daftar Mahasiswa (Real-time AJAX)</span>
                        <button type="button" onclick="loadMahasiswa()" class="btn btn-sm btn-outline-primary">Muat Ulang Data</button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">No</th>
                                        <th>NIM</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jurusan</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelMahasiswa">
                                    <tr><td colspan="5" class="text-center py-4 text-muted">Memuat data...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Update Data -->
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEdit" novalidate>
                    <div class="modal-body">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label for="editNim" class="form-label">NIM</label>
                            <input type="text" id="editNim" class="form-control" required>
                            <div class="invalid-feedback">NIM wajib diisi (8-15 digit angka).</div>
                        </div>
                        <div class="mb-3">
                            <label for="editNama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="editNama" class="form-control" required>
                            <div class="invalid-feedback">Nama lengkap minimal 3 karakter.</div>
                        </div>
                        <div class="mb-3">
                            <label for="editJurusan" class="form-label">Program Studi / Jurusan</label>
                            <input type="text" id="editJurusan" class="form-control" required>
                            <div class="invalid-feedback">Jurusan wajib diisi.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API_URL = 'http://127.0.0.1:8000/api/mahasiswa';
        const modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));

        // Validasi Form Client-Side
        function validasiInput(nimEl, namaEl, jurusanEl) {
            let valid = true;
            const nimVal = nimEl.value.trim();
            const namaVal = namaEl.value.trim();
            const jurusanVal = jurusanEl.value.trim();

            if (!/^\d{8,15}$/.test(nimVal)) {
                nimEl.classList.add('is-invalid');
                valid = false;
            } else {
                nimEl.classList.remove('is-invalid');
            }

            if (namaVal.length < 3) {
                namaEl.classList.add('is-invalid');
                valid = false;
            } else {
                namaEl.classList.remove('is-invalid');
            }

            if (jurusanVal === '') {
                jurusanEl.classList.add('is-invalid');
                valid = false;
            } else {
                jurusanEl.classList.remove('is-invalid');
            }

            return valid;
        }

        // READ (GET) - Menampilkan Data ke Tabel Tanpa Reload
        async function loadMahasiswa() {
            const statusBadge = document.getElementById('apiStatus');
            const tbody = document.getElementById('tabelMahasiswa');
            try {
                const response = await fetch(API_URL, {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) throw new Error('HTTP ' + response.status);

                const result = await response.json();
                statusBadge.className = 'badge bg-success';
                statusBadge.textContent = 'API & MySQL Aktif (200 OK)';

                if (result.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data mahasiswa di database.</td></tr>';
                    return;
                }

                tbody.innerHTML = result.data.map((mhs, index) => {
                    const safeNim = String(mhs.nim).replace(/'/g, "\\'");
                    const safeNama = String(mhs.nama).replace(/'/g, "\\'");
                    const safeJurusan = String(mhs.jurusan).replace(/'/g, "\\'");
                    return `
                        <tr>
                            <td class="ps-3">${index + 1}</td>
                            <td>${mhs.nim}</td>
                            <td>${mhs.nama}</td>
                            <td>${mhs.jurusan}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning me-1" onclick="bukaEdit(${mhs.id}, '${safeNim}', '${safeNama}', '${safeJurusan}')">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="hapusMahasiswa(${mhs.id}, '${safeNama}')">Hapus</button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch (error) {
                statusBadge.className = 'badge bg-danger';
                statusBadge.textContent = 'API Terputus';
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-danger">Gagal memuat data dari RESTful API.</td></tr>';
            }
        }

        // CREATE (POST) - Menambah Data Melalui Formulir AJAX
        document.getElementById('formTambah').addEventListener('submit', async function (e) {
            e.preventDefault();
            const nimEl = document.getElementById('nim');
            const namaEl = document.getElementById('nama');
            const jurusanEl = document.getElementById('jurusan');

            if (!validasiInput(nimEl, namaEl, jurusanEl)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Formulir',
                    text: 'Periksa kembali isian NIM, Nama, dan Jurusan Anda.'
                });
                return;
            }

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        nim: nimEl.value.trim(),
                        nama: namaEl.value.trim(),
                        jurusan: jurusanEl.value.trim()
                    })
                });
                const result = await response.json();

                if (response.ok) {
                    this.reset();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: result.message,
                        timer: 1800,
                        showConfirmButton: false
                    });
                    loadMahasiswa();
                } else {
                    const pesanError = result.errors
                        ? Object.values(result.errors).flat().join('<br>')
                        : (result.message || 'Gagal menyimpan data.');
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        html: pesanError
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Tidak dapat terhubung ke server API.'
                });
            }
        });

        // UPDATE (PUT) - Mengubah Data Melalui Modal AJAX
        function bukaEdit(id, nim, nama, jurusan) {
            document.getElementById('editId').value = id;
            const nimEl = document.getElementById('editNim');
            const namaEl = document.getElementById('editNama');
            const jurusanEl = document.getElementById('editJurusan');

            nimEl.value = nim;
            namaEl.value = nama;
            jurusanEl.value = jurusan;
            [nimEl, namaEl, jurusanEl].forEach(el => el.classList.remove('is-invalid'));
            modalEdit.show();
        }

        document.getElementById('formEdit').addEventListener('submit', async function (e) {
            e.preventDefault();
            const id = document.getElementById('editId').value;
            const nimEl = document.getElementById('editNim');
            const namaEl = document.getElementById('editNama');
            const jurusanEl = document.getElementById('editJurusan');

            if (!validasiInput(nimEl, namaEl, jurusanEl)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Formulir',
                    text: 'Pastikan seluruh kolom edit terisi dengan benar.'
                });
                return;
            }

            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        nim: nimEl.value.trim(),
                        nama: namaEl.value.trim(),
                        jurusan: jurusanEl.value.trim()
                    })
                });
                const result = await response.json();

                if (response.ok) {
                    modalEdit.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Diperbarui!',
                        text: result.message,
                        timer: 1800,
                        showConfirmButton: false
                    });
                    loadMahasiswa();
                } else {
                    const pesanError = result.errors
                        ? Object.values(result.errors).flat().join('<br>')
                        : (result.message || 'Gagal memperbarui data.');
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memperbarui',
                        html: pesanError
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Tidak dapat terhubung ke server API.'
                });
            }
        });

        // DELETE (DELETE) - Menghapus Data dengan Konfirmasi SweetAlert2
        function hapusMahasiswa(id, nama) {
            Swal.fire({
                title: 'Hapus Data Mahasiswa?',
                text: `Data "${nama}" akan dihapus permanen dari database.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (confirmation) => {
                if (confirmation.isConfirmed) {
                    try {
                        const response = await fetch(`${API_URL}/${id}`, {
                            method: 'DELETE',
                            headers: { 'Accept': 'application/json' }
                        });
                        const result = await response.json();

                        if (response.ok) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: result.message,
                                timer: 1800,
                                showConfirmButton: false
                            });
                            loadMahasiswa();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Menghapus',
                                text: result.message || 'Data gagal dihapus.'
                            });
                        }
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Jaringan',
                            text: 'Tidak dapat terhubung ke server API.'
                        });
                    }
                }
            });
        }

        // Panggil fungsi Read saat halaman pertama kali dimuat
        loadMahasiswa();
    </script>
</body>
</html>