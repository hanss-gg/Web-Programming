<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan Baru - PT. Rangga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">PT. Rangga</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Tambah Karyawan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('/pegawai/create') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Ex: Budi Santoso">
                            </div>

                            <div class="mb-3">
                                <label for="posisi" class="form-label">Posisi / Jabatan</label>
                                <select class="form-select" id="posisi" name="posisi">
                                    <option value="" selected disabled>Pilih Posisi</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Staff">Staff</option>
                                    <option value="Admin">Admin</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="gaji" class="form-label">Gaji (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="gaji" name="gaji" placeholder="Ex: 5000000">
                                </div>
                                <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ url('/pegawai') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
