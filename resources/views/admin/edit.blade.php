<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Workshop IT</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #f0fdf4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }
        .edit-wrapper {
            width: 100%;
            max-width: 720px;
        }
    </style>
</head>
<body>
    <div class="edit-wrapper">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-header bg-success text-white py-3 text-center">
                <h5 class="mb-0 fw-bold">Edit Data Workshop IT</h5>
            </div>
            <div class="card-body p-4 bg-white">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('workshops.update', $workshop->id_workshop) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3 text-center">
                        <label class="form-label fw-semibold d-block">Poster Saat Ini</label>
                        <img src="{{ asset('storage/' . $workshop->gambar) }}" alt="Poster" class="img-thumbnail mb-2" style="max-height: 160px;">
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                        <div class="form-text text-start">Kosongkan jika tidak ingin mengganti gambar.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tema Workshop <span class="text-danger">*</span></label>
                        <input type="text" name="tema" class="form-control @error('tema') is-invalid @enderror" value="{{ old('tema', $workshop->tema) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pembicara <span class="text-danger">*</span></label>
                        <input type="text" name="pembicara" class="form-control @error('pembicara') is-invalid @enderror" value="{{ old('pembicara', $workshop->pembicara) }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $workshop->lokasi) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $workshop->tanggal) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Penyelenggara <span class="text-danger">*</span></label>
                        <input type="text" name="penyelenggara" class="form-control @error('penyelenggara') is-invalid @enderror" value="{{ old('penyelenggara', $workshop->penyelenggara) }}">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-success px-4 fw-semibold">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
