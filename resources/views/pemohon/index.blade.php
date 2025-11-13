<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pemohon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(180deg,#f6f8fb,#fbfdff);font-family:Segoe UI, Roboto, Arial}
        .container{max-width:1100px;margin:2rem auto}
        .btn-gradient{background:linear-gradient(90deg,#6a11cb,#2575fc);color:#fff;border:none}
        #search:focus{box-shadow:0 6px 18px rgba(37,117,252,0.12);border-color:#2575fc}
        table.table tbody tr{transition:background .12s ease,transform .12s ease}
    </style>
</head>
<body>
    @include('partials.topbar')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center mb-3" data-aos="fade-down">
            <h3 class="mb-0">Daftar Pemohon</h3>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary me-2">Kembali ke Dashboard</a>
                <a href="{{ route('pemohon.create') }}" class="btn btn-gradient">Tambah Data Pemohon</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input id="search" class="form-control" placeholder="Cari berdasarkan NIK atau nama...">
                    </div>
                    <div class="col-md-6 text-end text-muted">
                        Menampilkan {{ $pemohons->total() }} hasil
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm" data-aos="fade-up">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="pemohonTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px">#</th>
                                <th>Nomor Pemohonan</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Tanggal Lahir</th>
                                <th>Alamat</th>
                                <th style="width:160px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pemohons as $p)
                                <tr data-aos="fade-up" data-aos-delay="{{ 80 + ($loop->index % 10) * 20 }}">
                                    <td>{{ $loop->iteration + ($pemohons->currentPage()-1)*$pemohons->perPage() }}</td>
                                    <td>{{ $p->nomor_pemohonan }}</td>
                                    <td class="text-monospace">{{ $p->nik }}</td>
                                    <td>{{ $p->nama_lengkap }}</td>
                                    <td>{{ $p->tanggal_lahir }}</td>
                                    <td>{{ Str::limit($p->alamat,60) }}</td>
                                    <td>
                                        <a href="{{ route('pemohon.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('pemohon.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $pemohons->links() }}
        </div>
    </div>

    <script>
        // client-side filter for quick searching
        document.getElementById('search')?.addEventListener('input', function(e){
            const q = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#pemohonTable tbody tr');
            rows.forEach(r => {
                const nik = r.children[2].textContent.toLowerCase();
                const nama = r.children[3].textContent.toLowerCase();
                r.style.display = (nik.includes(q) || nama.includes(q)) ? '' : 'none';
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
    </script>
</body>
</html>
