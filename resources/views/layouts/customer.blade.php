<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', config('app.name', 'RentGo')) — RentGo Fleet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-surface font-body-md text-on-surface antialiased overflow-x-hidden">
    <header x-data="{ mobileMenuOpen: false }"
            @keydown.escape.window="mobileMenuOpen = false"
            class="fixed top-0 left-0 w-full z-50 bg-surface/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
        <div class="h-16 max-w-7xl mx-auto px-margin-mobile md:px-margin flex items-center justify-between gap-space-sm">
            <!-- Left: Brand & Desktop Links -->
            <div class="flex items-center gap-space-lg min-w-0">
                <a href="{{ route('customer.catalog') }}" class="flex items-center gap-space-sm shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-secondary text-on-secondary flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">directions_car</span>
                    </div>
                    <span class="font-headline-sm text-headline-sm text-on-surface tracking-tight font-bold">RentGo</span>
                </a>

                @auth
                    <nav class="hidden lg:flex items-center gap-space-xs">
                        @if(auth()->user()->role === 'customer')
                            <a href="{{ route('customer.history') }}"
                               class="px-space-md py-space-sm font-label-md text-label-md rounded-lg transition-colors whitespace-nowrap {{ request()->routeIs('customer.history', 'customer.payment.*', 'customer.booking.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                                Riwayat Rental
                            </a>
                        @endif
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-space-md py-space-sm font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface rounded-lg transition-colors whitespace-nowrap">
                                Admin Dashboard
                            </a>
                        @endif
                    </nav>
                @endauth
            </div>

            <!-- Right: User Controls & Mobile Hamburger -->
            <div class="flex items-center gap-space-xs md:gap-space-md shrink-0">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <span class="hidden xl:inline-flex items-center gap-1.5 px-space-sm py-space-xs rounded-full font-label-sm text-label-sm bg-secondary-fixed text-on-secondary-fixed font-semibold">
                            <span class="material-symbols-outlined text-[14px]">visibility</span>
                            <span>Mode Pratinjau Admin</span>
                        </span>
                    @endif

                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.operations') : route('customer.history') }}"
                       aria-label="Notifikasi Rental"
                       class="relative p-2 text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high rounded-full transition-colors">
                        <span class="material-symbols-outlined text-[22px]">notifications</span>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-secondary rounded-full"></span>
                    </a>

                    <div class="hidden lg:flex items-center gap-space-sm pl-space-xs">
                        <div class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-label-md font-bold shrink-0">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="flex flex-col text-left leading-none">
                            <span class="font-label-md text-label-md text-on-surface font-semibold truncate max-w-[140px]">{{ auth()->user()->name }}</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">
                                {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Penyewa Terverifikasi' }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button type="submit"
                                class="px-space-sm py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="hidden lg:flex items-center gap-space-xs">
                        <a href="{{ route('login') }}"
                           class="px-space-md py-space-xs rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-space-md py-space-xs rounded-lg bg-secondary text-on-secondary font-label-md text-label-md hover:bg-secondary-container transition-colors shadow-sm">
                            Daftar
                        </a>
                    </div>
                @endauth

                <!-- Mobile Hamburger Toggle -->
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-label="Toggle Menu Navigasi"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-on-surface hover:bg-surface-container-high transition-colors focus:outline-none focus:ring-2 focus:ring-secondary">
                    <span class="material-symbols-outlined text-[24px]" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Panel -->
        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.outside="mobileMenuOpen = false"
             class="lg:hidden bg-surface-container-lowest border-t border-surface-container shadow-lg px-margin-mobile py-space-md space-y-space-sm">
            @auth
                <div class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
                    <div class="w-9 h-9 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-label-md font-bold shrink-0">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-title-sm text-title-sm text-on-surface truncate">{{ auth()->user()->name }}</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            @endauth

            <nav class="flex flex-col gap-space-xs">
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('customer.history') }}"
                           class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg font-label-md text-label-md {{ request()->routeIs('customer.history', 'customer.payment.*', 'customer.booking.*') ? 'bg-secondary-container text-on-secondary-container' : 'text-on-surface hover:bg-surface-container-low' }}">
                            <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                            <span>Riwayat Rental</span>
                        </a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-space-sm px-space-md py-2.5 rounded-lg font-label-md text-label-md text-secondary hover:bg-surface-container-low">
                            <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                            <span>Admin Dashboard</span>
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="pt-space-xs border-t border-surface-container">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-space-sm px-space-md py-2.5 rounded-lg font-label-md text-label-md text-error hover:bg-error-container/40 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-space-sm pt-space-xs">
                        <a href="{{ route('login') }}"
                           class="py-2.5 text-center rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="py-2.5 text-center rounded-lg bg-secondary text-on-secondary font-label-md text-label-md">
                            Daftar
                        </a>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main class="w-full pt-16 bg-surface min-h-[calc(100vh-16rem)]">
        <!-- Flash Notifications -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="max-w-7xl mx-auto px-margin-mobile md:px-margin pt-space-md">
                <div class="flex items-center justify-between gap-space-sm p-space-md rounded-xl bg-[#ECFDF5] text-[#065F46] ring-1 ring-[#A7F3D0] shadow-sm">
                    <div class="flex items-center gap-space-sm min-w-0">
                        <span class="material-symbols-outlined text-[#10B981] text-[20px] shrink-0">check_circle</span>
                        <span class="font-label-md text-label-md">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 rounded-lg hover:bg-[#D1FAE5] shrink-0">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="max-w-7xl mx-auto px-margin-mobile md:px-margin pt-space-md">
                <div class="flex items-center justify-between gap-space-sm p-space-md rounded-xl bg-error-container text-on-error-container ring-1 ring-error/20 shadow-sm">
                    <div class="flex items-center gap-space-sm min-w-0">
                        <span class="material-symbols-outlined text-error text-[20px] shrink-0">error</span>
                        <span class="font-label-md text-label-md">{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 rounded-lg hover:bg-error/10 shrink-0">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="w-full bg-surface-container-low shadow-[0_-1px_6px_rgba(0,0,0,0.02)] mt-space-xl">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin py-space-xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg pb-space-lg">
                <div class="space-y-space-sm">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-secondary text-[24px]">verified_user</span>
                        <h4 class="font-title-sm text-title-sm text-on-surface">Garansi Sewa 24/7</h4>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Perlindungan komprehensif unit mobil &amp; motor selama masa sewa, penggantian armada cepat bila terjadi kendala teknis.
                    </p>
                </div>
                <div class="space-y-space-sm">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-secondary text-[24px]">emergency</span>
                        <h4 class="font-title-sm text-title-sm text-on-surface">Hotline Darurat Roadside</h4>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Bantuan darurat bengkel rekanan &amp; derek 24 jam bebas pulsa: 0800-1-RENTGO (736846) siap respons cepat.
                    </p>
                </div>
                <div class="space-y-space-sm">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-secondary text-[24px]">policy</span>
                        <h4 class="font-title-sm text-title-sm text-on-surface">Izin Operasional Resmi</h4>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Terdaftar di Kemenhub &amp; Diskominfo RI: No. Reg SKK-KBLI 77100/RentGo/2025. Manajemen armada terintegrasi.
                    </p>
                </div>
                <div class="space-y-space-sm">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-secondary text-[24px]">fact_check</span>
                        <h4 class="font-title-sm text-title-sm text-on-surface">Standar Kelaikan Unit</h4>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Inspeksi 50 titik mekanikal sebelum serah terima unit menjamin kenyamanan &amp; keselamatan perjalanan Anda.
                    </p>
                </div>
            </div>
            <div class="pt-space-md flex flex-col md:flex-row items-center justify-between gap-space-sm border-t border-surface-container">
                <p class="font-body-sm text-body-sm text-on-surface-variant text-center md:text-left">
                    &copy; {{ date('Y') }} RentGo Fleet Management &amp; Mobility Solutions. Seluruh Hak Cipta Dilindungi Undang-Undang.
                </p>
                <div class="flex items-center gap-space-md font-label-sm text-label-sm text-on-surface-variant">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('customer.catalog') }}">Katalog Armada</a>
                    @auth
                        @if(auth()->user()->role === 'customer')
                            <a class="hover:text-on-surface transition-colors" href="{{ route('customer.history') }}">Riwayat Rental</a>
                        @endif
                    @endauth
                    <a class="hover:text-on-surface transition-colors" href="tel:08001736846">Pusat Bantuan</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
