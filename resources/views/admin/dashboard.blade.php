<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Workshop IT</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://datatables.net" rel="stylesheet">
    <style>
        .navbar-green {
            background-color: #059669;
        }
        .table-mint thead {
            background-color: #d1fae5;
            color: #065f46;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-green shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                Admin Workshop IT
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-light btn-sm">
                    Lihat Web Publik
                </a>
                <span class="text-white small">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Kartu Statistik -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-white border-start border-success border-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Data Workshop IT</h6>
                        <h3 class="fw-bold text-success mb-0">{{ $totalWorkshop }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Tabel Data Workshop -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0 fw-bold text-dark">Daftar Data Workshop IT</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('workshops.pdf') }}" target="_blank" class="btn btn-danger btn-sm">
                        Export PDF
                    </a>
                    <a href="{{ route('workshops.create') }}" class="btn btn-success btn-sm">
                        + Tambah Data
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabelWorkshop" class="table table-bordered table-striped align-middle w-100 table-mint">
                        <thead class="text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Gambar</th>
                                <th>Tema Workshop</th>
                                <th>Pembicara</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Penyelenggara</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($workshops as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset($item->gambar) }}" alt="Poster" class="img-thumbnail" style="width: 75px; height: 75px; object-fit: cover;">
                                    </td>
                                    <td class="fw-semibold">{{ $item->tema }}</td>
                                    <td>{{ $item->pembicara }}</td>
                                    <td>{{ $item->lokasi }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                    <td>{{ $item->penyelenggara }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('workshops.edit', $item->id_workshop) }}" class="btn btn-warning btn-sm text-dark mb-1">
                                            Edit
                                        </a>
                                        <form action="{{ route('workshops.destroy', $item->id_workshop) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data workshop ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm mb-1">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://jquery.com"></script>
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://datatables.net"></script>
    <script src="https://datatables.net"></script>
    <script>
        $(document).ready(function () {
            $('#tabelWorkshop').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Data kosong",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });
    </script>
</body>
</html>
