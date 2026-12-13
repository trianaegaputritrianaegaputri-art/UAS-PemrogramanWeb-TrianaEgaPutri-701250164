<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Nilai</title>
    <link href="{{ 'https://' . 'cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' }}" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">SIAKAD Nilai</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
                <a class="nav-link active" href="{{ route('nilai.index') }}">Pengelolaan Nilai</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <!-- Form Input Nilai -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Input Nilai Mahasiswa</div>
                    <div class="card-body">
                        <form action="{{ route('nilai.store') }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Pilih Mahasiswa</label>
                                <select name="nama_mahasiswa" class="form-select" required>
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    @foreach($mahasiswa as $mhs)
                                        <option value="{{ $mhs['nim'] }} - {{ $mhs['nama'] }}">
                                            {{ $mhs['nim'] }} - {{ $mhs['nama'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Mata Kuliah</label>
                                <input type="text" name="mata_kuliah" class="form-control" required placeholder="Contoh: Pemrograman Web">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nilai Tugas (20%)</label>
                                <input type="number" name="tugas" class="form-control" min="0" max="100" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nilai UTS (30%)</label>
                                <input type="number" name="uts" class="form-control" min="0" max="100" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nilai UAS (50%)</label>
                                <input type="number" name="uas" class="form-control" min="0" max="100" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Hitung & Simpan Nilai</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Hasil Olahan Nilai -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Rekapitulasi Nilai Akhir</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Mata Kuliah</th>
                                    <th>Nilai Akhir</th>
                                    <th>Grade</th>
                                    <th>Predikat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($daftarNilai as $index => $nilai)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $nilai['nama_mahasiswa'] }}</td>
                                        <td>{{ $nilai['mata_kuliah'] }}</td>
                                        <td>{{ $nilai['nilai_akhir'] }}</td>
                                        <td class="fw-bold">{{ $nilai['grade'] }}</td>
                                        <td>{{ $nilai['predikat'] }}</td>
                                        <td>
                                            <span class="badge {{ $nilai['status'] == 'Lulus' ? 'bg-success' : 'bg-danger' }}">
                                                {{ $nilai['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data nilai yang diproses.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ 'https://' . 'cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js' }}"></script>
</body>
</html>