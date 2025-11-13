<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Pemohonan Paspor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(180deg,#f6f8fb,#fbfdff);font-family:Inter,Segoe UI,Roboto,Arial}
        .sidebar{min-width:220px;max-width:260px;background:#fff;border-right:1px solid #eef2f6;min-height:100vh;padding:1rem}
        .hero{color:black;border-radius:12px;padding:1.25rem;margin-bottom:1rem}
        .stat-card{border-radius:12px;box-shadow:0 6px 18px rgba(16,24,40,0.06);transition:transform .22s cubic-bezier(.2,.9,.3,1),box-shadow .22s}
        .stat-card:hover{transform:translateY(-8px);box-shadow:0 14px 40px rgba(16,24,40,0.12)}
        .muted{color:#6b7280}
        .btn-gradient{background:linear-gradient(90deg,#6a11cb,#2575fc);color:#fff;border:none}
        .card .bg-primary, .card .bg-success, .card .bg-warning{box-shadow:0 6px 20px rgba(32,41,93,0.08)}
        .table tbody tr:hover{background:rgba(37,117,252,0.03)}
        /* topbar styles (matches screenshot) */
        .topbar{background:#2f2f33;color:#fff;padding:.45rem 0;border-bottom:1px solid rgba(0,0,0,0.08)}
        .brand-title{font-weight:600;letter-spacing:.2px}
        .brand-sub{font-size:12px;opacity:.95}
        .kanim-pill{background:rgba(255,255,255,0.08);color:#fff;padding:.35rem .9rem;border-radius:20px;font-size:13px;display:inline-flex;align-items:center;gap:.6rem}
        .kanim-pill svg{opacity:.95}
        .user-badge{display:inline-flex;align-items:center;gap:.6rem;padding:.15rem .35rem}
        .user-avatar{width:34px;height:34px;border-radius:50%;background:#ddd;display:inline-flex;align-items:center;justify-content:center;color:#333;font-weight:600}
    </style>
</head>
<body>
    @include('partials.topbar')

    <div class="d-flex">
        <aside class="sidebar">
            <h5>Menu</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pemohon.index') }}">Lihat Data</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pemohon.create') }}">Tambah Data</a></li>
            </ul>
        </aside>

        <main class="content flex-fill">
            <div class="container-fluid">
                <div class="hero d-flex justify-content-between align-items-center" data-aos="fade-up">
                    <div>
                        <h4 class="mb-1">Selamat Datang, {{ auth()->user()->name }}</h4>
                        <p class="muted mb-0">Ringkasan aktivitas pemohon dan statistik singkat</p>
                    </div>
                    <div>
                        <a href="{{ route('pemohon.create') }}" class="btn btn-gradient">Tambah Pemohon</a>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
                        <div class="card stat-card p-3" role="article" aria-label="Total pemohon">
                            <div class="d-flex align-items-center">
                                <div class="me-3 bg-primary text-white rounded-3 p-3">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0a8 8 0 1 0 8 8A8 8 0 0 0 8 0zM4 9h1V4H4v5zm3 3h1V4H7v8zm3-4h1V4h-1v4z"/></svg>
                                </div>
                                <div>
                                    <div class="muted">Total Pemohon</div>
                                    <div class="h4 mb-0"><span id="countTotal">{{ $totalPemohon ?? 0 }}</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
                        <div class="card stat-card p-3" role="article" aria-label="Pemohon baru">
                            <div class="d-flex align-items-center">
                                <div class="me-3 bg-success text-white rounded-3 p-3">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0a8 8 0 1 0 8 8A8 8 0 0 0 8 0zM6 10l-2-2 1-1 1 1 3-3 1 1-4 4z"/></svg>
                                </div>
                                <div>
                                    <div class="muted">Pemohon Baru (5)</div>
                                    <div class="h4 mb-0">{{ $recentPemohon->count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="190">
                        <div class="card stat-card p-3" role="article" aria-label="Aktivitas hari ini">
                            <div class="d-flex align-items-center">
                                <div class="me-3 bg-warning text-white rounded-3 p-3">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M7.938 2.016a.13.13 0 0 1 .125 0l6.857 3.6A.13.13 0 0 1 15 5.64v4.72a.13.13 0 0 1-.08.12l-6.857 3.6a.13.13 0 0 1-.125 0L1.06 10.2A.13.13 0 0 1 1 10.08V5.36c0-.05.03-.095.08-.12l6.857-3.6z"/></svg>
                                </div>
                                <div>
                                    <div class="muted">Aktifitas Hari Ini</div>
                                    <div class="h4 mb-0">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" data-aos="fade-up" data-aos-delay="260">
                    <div class="card-body">
                        <h5 class="mb-3">Recent Pemohon</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>#</th>
                                        <th>Nomor</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Tgl Lahir</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPemohon as $p)
                                        <tr data-aos="fade-up" data-aos-delay="{{ 300 + ($loop->index * 40) }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $p->nomor_pemohonan }}</td>
                                            <td class="text-monospace">{{ $p->nik }}</td>
                                            <td>{{ $p->nama_lengkap }}</td>
                                            <td>{{ $p->tanggal_lahir }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('pemohon.edit', $p) }}" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                                                <form action="{{ route('pemohon.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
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
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.8/countUp.umd.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true });

        // count up animation for total
        document.addEventListener('DOMContentLoaded', function(){
            var total = parseInt(document.getElementById('countTotal').textContent || '0');
            var options = { duration: 1.5, separator: ',' };
            var cu = new window.CountUp.CountUp('countTotal', total, options);
            if(!cu.error) cu.start();
        });
    </script>
</body>
</html>
