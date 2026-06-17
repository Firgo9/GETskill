<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Anggota Perpustakaan</h4>
            </div>
            <div class="card-body">
                <form action="{{ url('/update/'.$anggota->id_perpus) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib di Laravel untuk proses update/put --}}
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Kode Anggota</label>
                        <input type="text" name="kode_anggota" class="form-control" value="{{ $anggota->kode_anggota }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $anggota->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="laki-laki" {{ $anggota->jenis_kelamin == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ $anggota->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="{{ $anggota->tempat_lahir }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ $anggota->tanggal_lahir }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control" maxlength="12" value="{{ $anggota->telepon }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ $anggota->alamat }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
