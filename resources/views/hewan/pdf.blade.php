<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Hewan Peliharaan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { text-align:center; margin:0; }
        p.sub { text-align:center; margin:4px 0 16px; color:#555; }
        table { width:100%; border-collapse:collapse; }
        th, td { border:1px solid #444; padding:5px 6px; }
        th { background:#e9ecef; }
        img { width:48px; height:48px; object-fit:cover; }
        .c { text-align:center; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA HEWAN PELIHARAAN</h2>
    <p class="sub">Wahyudin (NIM: 251011701160) &bull; Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th><th>ID Hewan</th><th>Gambar</th><th>Nama Hewan</th>
                <th>Jenis</th><th>Usia</th><th>Pemilik</th><th>Ras/Spesies</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($hewans as $h)
            <tr>
                <td class="c">{{ $loop->iteration }}</td>
                <td class="c">{{ $h->id_hewan }}</td>
                <td class="c">
                    @php($imgPath = $h->gambar ? storage_path('app/public/' . $h->gambar) : null)
                    @if ($imgPath && file_exists($imgPath))
                        <img src="{{ $imgPath }}">
                    @else - @endif
                </td>
                <td>{{ $h->nama_hewan }}</td>
                <td>{{ $h->jenis }}</td>
                <td class="c">{{ $h->usia }} thn</td>
                <td>{{ $h->pemilik }}</td>
                <td>{{ $h->ras_spesies }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="c">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p>Total data: {{ $hewans->count() }}</p>
</body>
</html>
