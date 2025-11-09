<!doctype html>
<html lang="id">
<head>
    {{-- Meta --}}
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Icon --}}
    <link rel="icon" href="/logo.png" type="image/x-icon" />

    {{-- Judul --}}
    <title>Cash Flow</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Styles --}}
    @livewireStyles
    <link rel="stylesheet" href="/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.1/dist/trix.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Theme tweaks --}}
    <style>
        :root{
            --app-radius: 14px;
        }
        html,body{ height:100%; }
        body{
            font-family: 'Inter',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;
            background: #f6f7fb;
            color:#1f2937;
        }
        .navbar{
            position: sticky;
            top: 0; z-index: 1030;
            backdrop-filter: saturate(180%) blur(6px);
        }
        .navbar .nav-link{
            font-weight: 500;
            padding: .5rem .75rem;
            color:#4b5563;
        }
        .navbar .nav-link.active{
            color:#0d6efd;
            position: relative;
        }
        .navbar .nav-link.active::after{
            content:'';
            position:absolute; left:.5rem; right:.5rem; bottom:-.45rem;
            height:3px; border-radius:999px; background:#0d6efd;
        }
        .card{
            border:0; border-radius: var(--app-radius);
            box-shadow: 0 8px 24px rgba(16,24,40,.06), 0 2px 6px rgba(16,24,40,.04);
        }
        .card-title{ font-weight: 600; }
        .kpi{
            border-radius: var(--app-radius);
            background: white;
            box-shadow: 0 6px 18px rgba(16,24,40,.05);
            padding: 18px 18px;
        }
        .kpi .label{ color:#6b7280; font-size:.85rem; }
        .kpi .value{ font-size:1.35rem; font-weight:700; }
        .kpi .chip{ font-size:.78rem; padding:.2rem .5rem; border-radius:999px; }
        .table thead th{ color:#6b7280; font-weight:600; font-size:.86rem; }
        .table tbody td{ vertical-align: middle; }
        .empty{
            border:2px dashed #e5e7eb; border-radius: var(--app-radius);
            padding: 36px; text-align: center; color:#6b7280; background:#fff;
        }
        .btn-rounded{ border-radius: 999px; }
        .trix-content{ min-height: 120px; }
        .apexcharts-canvas{ width:100% !important; }
    </style>

    {{-- Slot tambahan bila perlu --}}
    @stack('head')
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="{{ route('app.home') }}">
            <i class="bi bi-wallet2 me-1"></i> Cash Flow
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="topNav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('app.finances.index') ? 'active' : '' }}"
                       href="{{ route('app.finances.index') }}"><i class="bi bi-journal-richtext me-1"></i>Catatan Keuangan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('app.finances.stats') ? 'active' : '' }}"
                       href="{{ route('app.finances.stats') }}"><i class="bi bi-graph-up-arrow me-1"></i>Lihat Statistik</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-muted small me-1">Halo, {{ auth()->user()->name }}</span>
                @endauth
                <a href="{{ route('auth.logout') }}" class="btn btn-sm btn-warning btn-rounded">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
    @stack('modals')
</main>



{{-- Scripts --}}
<script src="/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

{{-- Bridge modal untuk Livewire --}}
<script>
document.addEventListener("livewire:initialized", () => {
    Livewire.on("closeModal", ({id}) => {
        const inst = bootstrap.Modal.getInstance(document.getElementById(id));
        if (inst) inst.hide();
    });
    Livewire.on("showModal", ({id}) => {
        const inst = bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
        if (inst) inst.show();
    });
});
</script>

@livewireScripts

{{-- Vendor JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.1/dist/trix.umd.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Listener serbaguna untuk Livewire v3
    Livewire.on('swal', (...args) => {
      // Dukung 2 cara kirim: dispatch('swal', {title:'..'}) ATAU dispatch('swal', title:'..', text:'..')
      const payload = (args[0] && typeof args[0] === 'object' && !Array.isArray(args[0])) ? args[0] : {};

      const config = {
        // default yang ramah jika title/text tidak dikirim
        title: payload.title ?? (payload.icon === 'error' ? 'Terjadi Kesalahan' : 'Berhasil'),
        text: payload.text ?? payload.message ?? '',
        html: payload.html ?? undefined,
        icon: payload.icon ?? 'success',
        timer: payload.timer ?? undefined,
        showConfirmButton: payload.showConfirmButton ?? true,
        confirmButtonText: payload.confirmButtonText ?? 'OK',
        ...payload, // izinkan override penuh jika memang dikirim
      };

      if (window.Swal && typeof Swal.fire === 'function') {
        Swal.fire(config);
      } else {
        alert([config.title, config.text].filter(Boolean).join('\n'));
      }
    });
  });
</script>


{{-- Tempat script dari view/komponen --}}
@stack('scripts')
</body>
</html>
