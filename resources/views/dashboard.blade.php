<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Nilai Mahasiswa</title>
    <link href="{{ 'https://' . 'cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' }}" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">SIAKAD Nilai</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
                <a class="nav-link" href="{{ route('nilai.index') }}">Pengelolaan Nilai</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="p-4 mb-4 bg-white rounded-3 shadow-sm">
            <h2>Selamat Datang di Sistem Pengelolaan Nilai Mahasiswa</h2>
            <p class="text-muted">Aplikasi web berbasis Laravel Framework untuk mengelola data mahasiswa dan menghitung rekapitulasi nilai akhir secara otomatis.</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card border-primary shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Total Mahasiswa Terdaftar</h5>
                        <h2 class="display-5 fw-bold">{{ $totalMahasiswa }}</h2>
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-primary mt-2">Kelola Mahasiswa</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border-success shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-success">Total Data Nilai Diproses</h5>
                        <h2 class="display-5 fw-bold">{{ $totalNilai }}</h2>
                        <a href="{{ route('nilai.index') }}" class="btn btn-sm btn-success mt-2">Kelola Nilai</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ 'https://' . 'cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js' }}"></script>
</body>
</html>