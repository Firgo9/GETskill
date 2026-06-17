<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Daftar Anggota Perpustakaan</h3>
                <a href="{{ url('/tambah') }}" class="btn btn-light btn-sm text-primary fw-bold">+ Tambah Anggota</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat, Tanggal Lahir</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_anggota as $index => $anggota)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $anggota->kode_anggota }}</td>
                                <td>{{ $anggota->nama }}</td>
                                <td>{{ ucfirst($anggota->jenis_kelamin) }}</td>
                                <td>{{ $anggota->tempat_lahir }}, {{ $anggota->tanggal_lahir }}</td>
                                <td>{{ $anggota->telepon }}</td>
                                <td>{{ $anggota->alamat }}</td>
                                <td>
                                    <!-- Tombol Edit (Kuning) -->
                                    <a href="{{ url('/edit/'.$anggota->id_perpus) }}" class="btn btn-warning btn-sm me-1 fw-bold">Edit</a>
                                    
                                    <!-- Tombol Delete (Merah) dengan Form POST + Method DELETE -->
                                    <form action="{{ url('/hapus/'.$anggota->id_perpus) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://jsdelivr.net"></script>
</body>
</html>
