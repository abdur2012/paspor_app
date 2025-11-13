<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pemohonan Paspor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(180deg,#f6f8fb,#fbfdff);min-height:100vh;display:flex;align-items:center;justify-content:center}
        .login-card{max-width:460px;width:100%;border-radius:12px;overflow:hidden}
        .login-hero{background:linear-gradient(90deg,#6a11cb,#2575fc);color:#fff;padding:1rem}
        .form-control:focus{box-shadow:0 6px 18px rgba(37,117,252,0.15);border-color:#2575fc}
        .btn-gradient{background:linear-gradient(90deg,#6a11cb,#2575fc);color:#fff;border:none}
    </style>
</head>
<body>
    <!-- topbar removed for login page to provide a cleaner login layout -->
    <div class="container mt-3 d-flex justify-content-center">
        <div class="card login-card shadow-sm" data-aos="zoom-in">
        <div class="login-hero d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Masuk - Pemohon Paspor</h4>
                <small>Gunakan NIK dan password yang terdaftar</small>
            </div>
            <div>
                <a href="/" class="text-white text-decoration-none">Beranda</a>
            </div>
        </div>
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" aria-label="Form login pemohon">
                @csrf
                <div class="mb-3">
                    <label for="nik" class="form-label">NIK</label>
                    <input id="nik" name="nik" value="{{ old('nik') }}" required autofocus class="form-control">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input id="password" name="password" type="password" required class="form-control" aria-describedby="togglePassword">
                        <button type="button" class="btn btn-outline-light" id="togglePassword" aria-pressed="false" aria-label="Tampilkan password">Show</button>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn btn-gradient">Masuk</button>
                    <a href="/" class="text-muted">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        toggleBtn?.addEventListener('click', function(){
            const input = document.getElementById('password');
            if(!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            this.textContent = isHidden ? 'Hide' : 'Show';
            this.setAttribute('aria-pressed', String(isHidden));
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });
    </script>
</body>
</html>
