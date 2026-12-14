<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Workshop IT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #0d6efd;
            color: #ffffff;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA WORKSHOP IT</h2>
        <p>Dicetak pada: {{ date('d-m-Y H:i') }} </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Poster</th>
                <th width="25%">Tema Workshop</th>
                <th width="18%">Pembicara</th>
                <th width="15%">Lokasi</th>
                <th width="10%">Tanggal</th>
                <th width="15%">Penyelenggara</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($workshops as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        <img src="{{ public_path('storage/' . $item->gambar) }}" alt="Poster">
                    </td>
                    <td>{{ $item->tema }}</td>
                    <td>{{ $item->pembicara }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $item->penyelenggara }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data workshop.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
