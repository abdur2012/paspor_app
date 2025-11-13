<header class="topbar">
    <style>
        .topbar{background:#2f2f33;color:#fff;padding:.45rem 0;border-bottom:1px solid rgba(0,0,0,0.08)}
        .brand-title{font-weight:600;letter-spacing:.2px}
        .brand-sub{font-size:12px;opacity:.95}
        .kanim-pill{background:rgba(255,255,255,0.08);color:#fff;padding:.35rem .9rem;border-radius:20px;font-size:13px;display:inline-flex;align-items:center;gap:.6rem}
        .kanim-pill svg{opacity:.95}
        .user-badge{display:inline-flex;align-items:center;gap:.6rem;padding:.15rem .35rem}
        .user-avatar{width:34px;height:34px;border-radius:50%;background:#ddd;display:inline-flex;align-items:center;justify-content:center;color:#333;font-weight:600}
        .topbar a { color: #fff; text-decoration: none }
    </style>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <img src="https://raw.githubusercontent.com/github/explore/main/topics/indonesia/indonesia.png" alt="logo" style="width:40px;height:40px;object-fit:cover;border-radius:6px">
                <div>
                    <div class="brand-title">SISTEM PENERBITAN DOKUMEN PERJALANAN</div>
                    <div class="brand-sub">REPUBLIK INDONESIA</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="kanim-pill">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" fill="#fff" opacity="0.12"/></svg>
                    <div>KANIM KELAS I TPI CIREBON</div>
                </div>

                <div class="user-badge">
                    <div class="user-avatar">@if(auth()->check()){{ strtoupper(substr(auth()->user()->name,0,1)) }}@else U @endif</div>
                    <div style="color:#fff;font-weight:600">@if(auth()->check()){{ auth()->user()->name }}@else Guest @endif</div>
                    @if(auth()->check())
                        <form method="POST" action="{{ route('logout') }}" style="margin:0 0 0 .6rem;">
                            @csrf
                            <button class="btn btn-sm btn-outline-light" style="border-color:rgba(255,255,255,0.18);">Logout</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
