<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Hewan Peliharaan | Wahyudin (251011701160)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .hero { background:linear-gradient(135deg,#0d6efd 0%,#6610f2 100%); color:#fff; padding:6rem 0 5rem; }
        .stat { background:#fff; border-radius:14px; margin-top:-3rem; box-shadow:0 6px 24px rgba(0,0,0,.1); }
        .pet-card { border:0; border-radius:16px; overflow:hidden; transition:.25s; box-shadow:0 2px 12px rgba(0,0,0,.08); }
        .pet-card:hover { transform:translateY(-6px); box-shadow:0 10px 28px rgba(0,0,0,.15); }
        .pet-card img { height:210px; object-fit:cover; }
        .filter-btn.active { background:#0d6efd; color:#fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-paw-fill me-2"></i>PetData</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse justify-content-end" id="nav">
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#koleksi">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item">
                    @auth
                        <a class="btn btn-primary btn-sm" href="{{ route('hewan.index') }}">Dashboard</a>
                    @else
                        <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero text-center">
    <div class="container pt-4">
        <span class="badge rounded-pill text-bg-light text-primary fw-semibold px-3 py-2 mb-3">
            UAS Rekayasa Web &bull; Wahyudin (251011701160)
        </span>
        <h1 class="display-4 fw-bold">Data Hewan Peliharaan</h1>
        <p class="lead mb-4">Kenali sahabat berbulu, bersisik, dan bersayap yang terdaftar di sistem kami.</p>
        <a href="#koleksi" class="btn btn-light btn-lg px-4">Lihat Koleksi <i class="bi bi-arrow-down ms-1"></i></a>
    </div>
</section>

<section class="container">
    <div class="row stat text-center py-4 mx-2 mx-md-0">
        <div class="col-4"><h2 class="text-primary mb-0">{{ $stats['total'] }}</h2><small class="text-muted">Total Hewan</small></div>
        <div class="col-4"><h2 class="text-primary mb-0">{{ $stats['jenis'] }}</h2><small class="text-muted">Jenis</small></div>
        <div class="col-4"><h2 class="text-primary mb-0">{{ $stats['pemilik'] }}</h2><small class="text-muted">Pemilik</small></div>
    </div>
</section>

<section class="container py-5" id="koleksi">
    <h2 class="text-center fw-bold mb-4">Koleksi Hewan</h2>

    <div class="row g-3 justify-content-center mb-4">
        <div class="col-md-5">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, pemilik, atau ras...">
        </div>
    </div>
    <div class="text-center mb-4 d-flex flex-wrap gap-2 justify-content-center">
        <button class="btn btn-outline-primary btn-sm filter-btn active" data-filter="all">Semua</button>
        @foreach ($jenisList as $j)
            <button class="btn btn-outline-primary btn-sm filter-btn" data-filter="{{ $j }}">{{ $j }}</button>
        @endforeach
    </div>

    <div class="row g-4" id="grid">
        @forelse ($hewans as $h)
            <div class="col-sm-6 col-lg-3 item" data-jenis="{{ $h->jenis }}"
                 data-text="{{ strtolower($h->nama_hewan . ' ' . $h->pemilik . ' ' . $h->ras_spesies . ' ' . $h->jenis) }}">
                <div class="card pet-card h-100">
                    <img src="{{ $h->gambar_url }}" class="card-img-top" alt="{{ $h->nama_hewan }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-primary align-self-start mb-2">{{ $h->jenis }}</span>
                        <h5 class="card-title mb-1">{{ $h->nama_hewan }}</h5>
                        <p class="text-muted small mb-2">{{ $h->ras_spesies }}</p>
                        <ul class="list-unstyled small mb-3">
                            <li><i class="bi bi-hash me-2 text-primary"></i>ID Hewan: {{ $h->id_hewan }}</li>
                            <li><i class="bi bi-hourglass-split me-2 text-primary"></i>{{ $h->usia }} tahun</li>
                            <li><i class="bi bi-person me-2 text-primary"></i>{{ $h->pemilik }}</li>
                        </ul>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-auto detail-btn"
                                data-bs-toggle="modal" data-bs-target="#detailModal"
                                data-id="{{ $h->id_hewan }}"
                                data-nama="{{ $h->nama_hewan }}"
                                data-jenis="{{ $h->jenis }}"
                                data-usia="{{ $h->usia }}"
                                data-pemilik="{{ $h->pemilik }}"
                                data-ras="{{ $h->ras_spesies }}"
                                data-gambar="{{ $h->gambar_url }}">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada data hewan.</p>
        @endforelse
    </div>
    <p id="kosong" class="text-center text-muted mt-4 d-none">Tidak ada hewan yang cocok.</p>
</section>

<section class="bg-light py-5" id="tentang">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Tentang Aplikasi</h2>
        <p class="text-muted mx-auto mb-2" style="max-width:640px">
            Aplikasi pendataan hewan peliharaan berbasis Laravel 12. Administrator dapat mengelola data
            (tambah, ubah, hapus) dan mencetak laporan PDF setelah login.
        </p>
        <p class="text-muted small mb-0">
            Disusun oleh <strong>Wahyudin</strong> &mdash; NIM <strong>251011701160</strong> (Kategori NIM Akhir 0: Data Hewan Peliharaan)
        </p>
    </div>
</section>

<footer class="bg-dark text-white-50 text-center py-3 small">
    &copy; {{ date('Y') }} Wahyudin (251011701160) &bull; Prodi Sistem Informasi &mdash; Universitas Pamulang
</footer>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalNama">Detail Hewan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img id="modalGambar" src="" alt="Foto Hewan" class="img-fluid rounded w-100 mb-3" style="max-height:240px; object-fit:cover;">
                <table class="table table-sm mb-0">
                    <tr><th style="width:140px">ID Hewan</th><td id="modalId"></td></tr>
                    <tr><th>Nama Hewan</th><td id="modalNamaText"></td></tr>
                    <tr><th>Jenis</th><td><span class="badge bg-primary" id="modalJenis"></span></td></tr>
                    <tr><th>Usia</th><td id="modalUsia"></td></tr>
                    <tr><th>Pemilik</th><td id="modalPemilik"></td></tr>
                    <tr><th>Ras/Spesies</th><td id="modalRas"></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const items = document.querySelectorAll('.item');
    const btns = document.querySelectorAll('.filter-btn');
    const cari = document.getElementById('cari');
    const kosong = document.getElementById('kosong');
    let filter = 'all';

    function apply() {
        const q = cari.value.trim().toLowerCase();
        let shown = 0;
        items.forEach(el => {
            const ok = (filter === 'all' || el.dataset.jenis === filter) && el.dataset.text.includes(q);
            el.classList.toggle('d-none', !ok);
            if (ok) shown++;
        });
        kosong.classList.toggle('d-none', shown > 0 || items.length === 0);
    }
    btns.forEach(b => b.addEventListener('click', () => {
        btns.forEach(x => x.classList.remove('active'));
        b.classList.add('active');
        filter = b.dataset.filter;
        apply();
    }));
    cari.addEventListener('input', apply);

    document.querySelectorAll('.detail-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('modalId').textContent = btn.dataset.id;
            document.getElementById('modalNama').textContent = btn.dataset.nama;
            document.getElementById('modalNamaText').textContent = btn.dataset.nama;
            document.getElementById('modalJenis').textContent = btn.dataset.jenis;
            document.getElementById('modalUsia').textContent = btn.dataset.usia + ' tahun';
            document.getElementById('modalPemilik').textContent = btn.dataset.pemilik;
            document.getElementById('modalRas').textContent = btn.dataset.ras;
            document.getElementById('modalGambar').src = btn.dataset.gambar;
        });
    });
</script>
</body>
</html>
