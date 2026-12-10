<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>403 Akses Dibatasi — RentGo Fleet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex items-center justify-center p-margin-mobile md:p-margin">
    <div class="max-w-lg w-full bg-surface-container-lowest rounded-2xl shadow-lg p-space-xl text-center space-y-space-md">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-error-container text-error flex items-center justify-center">
            <span class="material-symbols-outlined text-[36px]">gpp_bad</span>
        </div>

        <div class="space-y-space-xs">
            <span class="font-label-sm text-label-sm uppercase tracking-wider text-error font-bold">Error 403 • Akses Ditolak</span>
            <h1 class="font-headline-md text-headline-md text-on-surface font-bold">Hak Akses Tidak Sesuai</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-space-sm pt-space-xs">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="w-full sm:w-auto px-space-lg py-space-sm rounded-xl bg-secondary text-on-secondary font-label-md text-label-md font-semibold hover:bg-secondary-container transition-colors inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                        <span>Ke Admin Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('customer.catalog') }}"
                       class="w-full sm:w-auto px-space-lg py-space-sm rounded-xl bg-secondary text-on-secondary font-label-md text-label-md font-semibold hover:bg-secondary-container transition-colors inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">directions_car</span>
                        <span>Kembali ke Katalog</span>
                    </a>
                @endif
            @else
                <a href="{{ route('customer.catalog') }}"
                   class="w-full sm:w-auto px-space-lg py-space-sm rounded-xl bg-secondary text-on-secondary font-label-md text-label-md font-semibold hover:bg-secondary-container transition-colors">
                    Kembali ke Beranda
                </a>
            @endauth
        </div>
    </div>
</body>
</html>
