<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Informasi Workshop IT</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        .navbar-green {
            background-color: #065f46;
        }
        .hero-section {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 65px 0;
        }
        .card-workshop {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
        }
        .card-workshop:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(6, 95, 70, 0.18) !important;
        }
        .card-img-top {
            height: 210px;
            object-fit: cover;
        }
        .badge-mint {
            background-color: #d1fae5;
            color: #065f46;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-green sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                Workshop IT Hub
            </a>
            <div class="ms-auto">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light text-success fw-semibold btn-sm">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Jadwal & Informasi Workshop IT</h1>
            <p class="lead mb-0 opacity-90">Klik pada kartu workshop untuk melihat detail poster dan informasi acara.</p>
        </div>
    </header>

    <!-- Katalog Workshop -->
    <main class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark mb-0">Daftar Workshop Terbaru</h3>
            <span class="badge bg-success fs-6">{{ $workshops->count() }} Event Tersedia</span>
        </div>

        <div class="row g-4">
            @forelse ($workshops as $item)
                <div class="col-md-6 col-lg-4">
                    <!-- Kartu Bisa Diklik untuk Membuka Modal Detail -->
                    <div class="card h-100 border-0 shadow-sm card-workshop" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id_workshop }}">
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->tema }}">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge badge-mint px-2 py-1">
                                    Tanggal: {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </span>
                            </div>
                            <h5 class="card-title fw-bold text-dark">{{ $item->tema }}</h5>
                            <ul class="list-unstyled text-muted small mt-2 mb-3">
                                <li class="mb-1"><strong>Pembicara:</strong> {{ $item->pembicara }}</li>
                                <li class="mb-1"><strong>Lokasi:</strong> {{ $item->lokasi }}</li>
                                <li><strong>Penyelenggara:</strong> {{ $item->penyelenggara }}</li>
                            </ul>
                            <div class="mt-auto pt-2 border-top text-end">
                                <span class="text-success small fw-semibold">Lihat Detail &rarr;</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Pop-up Detail Workshop -->
                <div class="modal fade" id="detailModal{{ $item->id_workshop }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title fw-bold">Detail Informasi Workshop</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row g-4 align-items-center">
                                    <div class="col-md-5 text-center">
                                        <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded shadow-sm" alt="{{ $item->tema }}">
                                    </div>
                                    <div class="col-md-7">
                                        <span class="badge badge-mint mb-2 px-3 py-2">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                        </span>
                                        <h4 class="fw-bold text-dark mb-3">{{ $item->tema }}</h4>
                                        <table class="table table-borderless table-sm mb-0">
                                            <tr>
                                                <td width="35%" class="text-muted fw-semibold">Pembicara</td>
                                                <td>: {{ $item->pembicara }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Lokasi</td>
                                                <td>: {{ $item->lokasi }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-semibold">Penyelenggara</td>
                                                <td>: {{ $item->penyelenggara }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-success text-center py-5 shadow-sm border-0">
                        <h5 class="fw-bold">Belum Ada Jadwal Workshop IT</h5>
                        <p class="mb-0 text-muted">Silakan login sebagai admin untuk menambahkan data workshop.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="navbar-green text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0 small">&copy; {{ date('Y') }} Sistem Informasi Workshop IT - UAS Pemrograman Web</p>
        </div>
    </footer>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
