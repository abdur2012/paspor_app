<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pemohon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(180deg,#f6f8fb,#fbfdff)}
        .form-container{max-width:980px;margin:2.5rem auto}
        .form-hero{color:black;padding:1rem;border-radius:12px}
        .form-card{border-radius:12px;overflow:hidden}
        .form-control:focus{box-shadow:0 6px 18px rgba(37,117,252,0.15);border-color:#2575fc}
        .btn-gradient{background:linear-gradient(90deg,#6a11cb,#2575fc);color:#fff;border:none}
    </style>
</head>
<body>
    @include('partials.topbar')
    <div class="container form-container mt-3">
        <div class="card shadow-sm form-card" data-aos="fade-up">
            <div class="form-hero d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Tambah Pemohon</h4>
                    <small>Isi data pemohon dengan lengkap untuk proses pengajuan paspor</small>
                </div>
                <div>
                    <a href="{{ route('dashboard') }}" class="btn btn-gradient btn-sm me-2">Dashboard</a>
                    <a href="{{ route('pemohon.index') }}" class="btn btn-outline-secondary btn-sm">Daftar</a>
                </div>
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div>
                @endif

                <form method="POST" action="{{ route('pemohon.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Pemohonan</label>
                            <input name="nomor_pemohonan" value="{{ old('nomor_pemohonan') }}" required class="form-control" placeholder="Masukan No Pemohonan">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input name="nik" value="{{ old('nik') }}" required class="form-control" placeholder="16 digit NIK" pattern="\d{16}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="form-control" placeholder="Nama sesuai KTP">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir</label>
                            <input name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">--Pilih--</option>
                                <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Provinsi</label>
                            <select name="provinsi" class="form-select">
                                <option value="">-- Pilih Provinsi --</option>
                                <option value="Aceh" {{ old('provinsi')=='Aceh' ? 'selected' : '' }}>Aceh</option>
                                <option value="Sumatera Utara" {{ old('provinsi')=='Sumatera Utara' ? 'selected' : '' }}>Sumatera Utara</option>
                                <option value="Sumatera Barat" {{ old('provinsi')=='Sumatera Barat' ? 'selected' : '' }}>Sumatera Barat</option>
                                <option value="Riau" {{ old('provinsi')=='Riau' ? 'selected' : '' }}>Riau</option>
                                <option value="Jambi" {{ old('provinsi')=='Jambi' ? 'selected' : '' }}>Jambi</option>
                                <option value="Sumatera Selatan" {{ old('provinsi')=='Sumatera Selatan' ? 'selected' : '' }}>Sumatera Selatan</option>
                                <option value="Bengkulu" {{ old('provinsi')=='Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                                <option value="Lampung" {{ old('provinsi')=='Lampung' ? 'selected' : '' }}>Lampung</option>
                                <option value="Kepulauan Bangka Belitung" {{ old('provinsi')=='Kepulauan Bangka Belitung' ? 'selected' : '' }}>Kepulauan Bangka Belitung</option>
                                <option value="Kepulauan Riau" {{ old('provinsi')=='Kepulauan Riau' ? 'selected' : '' }}>Kepulauan Riau</option>
                                <option value="DKI Jakarta" {{ old('provinsi')=='DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                                <option value="Jawa Barat" {{ old('provinsi')=='Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                                <option value="Jawa Tengah" {{ old('provinsi')=='Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                                <option value="DI Yogyakarta" {{ old('provinsi')=='DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                                <option value="Jawa Timur" {{ old('provinsi')=='Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                                <option value="Banten" {{ old('provinsi')=='Banten' ? 'selected' : '' }}>Banten</option>
                                <option value="Bali" {{ old('provinsi')=='Bali' ? 'selected' : '' }}>Bali</option>
                                <option value="Nusa Tenggara Barat" {{ old('provinsi')=='Nusa Tenggara Barat' ? 'selected' : '' }}>Nusa Tenggara Barat</option>
                                <option value="Nusa Tenggara Timur" {{ old('provinsi')=='Nusa Tenggara Timur' ? 'selected' : '' }}>Nusa Tenggara Timur</option>
                                <option value="Kalimantan Barat" {{ old('provinsi')=='Kalimantan Barat' ? 'selected' : '' }}>Kalimantan Barat</option>
                                <option value="Kalimantan Tengah" {{ old('provinsi')=='Kalimantan Tengah' ? 'selected' : '' }}>Kalimantan Tengah</option>
                                <option value="Kalimantan Selatan" {{ old('provinsi')=='Kalimantan Selatan' ? 'selected' : '' }}>Kalimantan Selatan</option>
                                <option value="Kalimantan Timur" {{ old('provinsi')=='Kalimantan Timur' ? 'selected' : '' }}>Kalimantan Timur</option>
                                <option value="Kalimantan Utara" {{ old('provinsi')=='Kalimantan Utara' ? 'selected' : '' }}>Kalimantan Utara</option>
                                <option value="Sulawesi Utara" {{ old('provinsi')=='Sulawesi Utara' ? 'selected' : '' }}>Sulawesi Utara</option>
                                <option value="Sulawesi Tengah" {{ old('provinsi')=='Sulawesi Tengah' ? 'selected' : '' }}>Sulawesi Tengah</option>
                                <option value="Sulawesi Selatan" {{ old('provinsi')=='Sulawesi Selatan' ? 'selected' : '' }}>Sulawesi Selatan</option>
                                <option value="Sulawesi Tenggara" {{ old('provinsi')=='Sulawesi Tenggara' ? 'selected' : '' }}>Sulawesi Tenggara</option>
                                <option value="Gorontalo" {{ old('provinsi')=='Gorontalo' ? 'selected' : '' }}>Gorontalo</option>
                                <option value="Sulawesi Barat" {{ old('provinsi')=='Sulawesi Barat' ? 'selected' : '' }}>Sulawesi Barat</option>
                                <option value="Maluku" {{ old('provinsi')=='Maluku' ? 'selected' : '' }}>Maluku</option>
                                <option value="Maluku Utara" {{ old('provinsi')=='Maluku Utara' ? 'selected' : '' }}>Maluku Utara</option>
                                <option value="Papua" {{ old('provinsi')=='Papua' ? 'selected' : '' }}>Papua</option>
                                <option value="Papua Barat" {{ old('provinsi')=='Papua Barat' ? 'selected' : '' }}>Papua Barat</option>
                                <option value="Papua Tengah" {{ old('provinsi')=='Papua Tengah' ? 'selected' : '' }}>Papua Tengah</option>
                                <option value="Papua Pegunungan" {{ old('provinsi')=='Papua Pegunungan' ? 'selected' : '' }}>Papua Pegunungan</option>
                                <option value="Papua Selatan" {{ old('provinsi')=='Papua Selatan' ? 'selected' : '' }}>Papua Selatan</option>
                                <option value="Papua Barat Daya" {{ old('provinsi')=='Papua Barat Daya' ? 'selected' : '' }}>Papua Barat Daya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kota / Kabupaten</label>
                            <input name="kota_kabupaten" value="{{ old('kota_kabupaten') }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kecamatan</label>
                            <input name="kecamatan" value="{{ old('kecamatan') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap (jalan, RT/RW, kelurahan)">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Agama</label>
                            <select name="agama" class="form-select" required>
                                <option value="">-- Pilih Agama --</option>
                                <option value="Islam" {{ old('agama')=='Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama')=='Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama')=='Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama')=='Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama')=='Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ old('agama')=='Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Perkawinan</label>
                            <select name="status_perkawinan" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Belum Kawin" {{ old('status_perkawinan')=='Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                <option value="Kawin" {{ old('status_perkawinan')=='Kawin' ? 'selected' : '' }}>Kawin</option>
                                <option value="Cerai Hidup" {{ old('status_perkawinan')=='Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                <option value="Cerai Mati" {{ old('status_perkawinan')=='Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pekerjaan</label>
                            <input name="pekerjaan" value="{{ old('pekerjaan') }}" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Nama Ibu Kandung</label>
                            <input name="nama_ibu_kandung" value="{{ old('nama_ibu_kandung') }}" class="form-control">
                        </div>

                        <div class="col-md-8"></div>
                        <div class="col-md-4 text-end">
                            <button type="submit" class="btn btn-gradient">Simpan</button>
                            <a href="{{ route('pemohon.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 650, once: true });
    </script>
</body>
</html>
