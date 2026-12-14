<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Workshop IT</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0 fw-bold">Tambah Data Workshop IT</h5>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('workshops.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Poster / Gambar Workshop <span class="text-danger">*</span></label>
                                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                                <div class="form-text">Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB).</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tema Workshop <span class="text-danger">*</span></label>
                                <input type="text" name="tema" class="form-control @error('tema') is-invalid @enderror" value="{{ old('tema') }}" placeholder="Contoh: Membangun Aplikasi Web Modern dengan Laravel 12">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pembicara <span class="text-danger">*</span></label>
                                <input type="text" name="pembicara" class="form-control @error('pembicara') is-invalid @enderror" value="{{ old('pembicara') }}" placeholder="Contoh: Dr. Budi Santoso, M.Kom.">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" placeholder="Contoh: Auditorium Kampus / Zoom Meeting">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal') }}">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Penyelenggara <span class="text-danger">*</span></label>
                                <input type="text" name="penyelenggara" class="form-control @error('penyelenggara') is-invalid @enderror" value="{{ old('penyelenggara') }}" placeholder="Contoh: Himpunan Mahasiswa Teknik Informatika">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-success px-4">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
