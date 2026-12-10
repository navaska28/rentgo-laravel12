<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Admin Console') — RentGo Fleet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false"
      class="bg-surface font-body-md text-on-surface antialiased overflow-x-hidden">
    <!-- Dark Backdrop Overlay for Mobile Drawer -->
    <div x-show="sidebarOpen"
         x-cloak
         x-transition.opacity
         @click="sidebarOpen = false"
         aria-hidden="true"
         class="fixed inset-0 z-40 bg-on-surface/50 backdrop-blur-sm lg:hidden"></div>

    <!-- Collapsible Off-Canvas Sidebar Drawer -->
    <aside id="admin-sidebar"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed left-0 top-0 h-full w-64 bg-surface-container-low z-50 flex flex-col justify-between py-space-md shadow-[0_1px_12px_rgba(0,0,0,0.08)] lg:shadow-[0_1px_8px_rgba(0,0,0,0.04)] transition-transform duration-200 ease-out -translate-x-full lg:translate-x-0">
        <div class="flex flex-col gap-space-lg">
            <div class="px-space-lg flex items-center justify-between gap-space-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-space-sm">
                    <div class="w-9 h-9 rounded-xl bg-secondary text-on-secondary flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">directions_car</span>
                    </div>
                    <span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">RentGo Fleet</span>
                </a>
                <button type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup Menu Sidebar"
                        class="lg:hidden p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-secondary">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <nav class="flex flex-col gap-space-xs px-space-md">
                <a href="{{ route('admin.dashboard') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md text-label-md transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span>Ringkasan Armada</span>
                </a>
                <a href="{{ route('admin.vehicles.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md text-label-md transition-colors {{ request()->routeIs('admin.vehicles.*') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">directions_car</span>
                    <span>Kendaraan</span>
                </a>
                <a href="{{ route('admin.operations') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-label-md text-label-md transition-colors {{ request()->routeIs('admin.operations*') ? 'bg-secondary-container text-on-secondary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">build_circle</span>
                    <span>Kelola Operasional</span>
                </a>
            </nav>
        </div>

        <div class="px-space-md space-y-space-sm">
            <div class="bg-surface-container p-space-md rounded-xl space-y-space-xs">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Status Server</span>
                    <span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim"></span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface">GPS &amp; Telemetri Aktif 100%</p>
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-space-xs px-space-md py-2 rounded-lg bg-surface-container-lowest text-error font-label-md text-label-md hover:bg-error-container/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            @endauth
        </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="lg:pl-64 min-w-0">
        <header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-surface/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-30 px-margin-mobile lg:px-space-lg flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <button type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka Menu Sidebar"
                        class="lg:hidden p-2 rounded-lg text-on-surface hover:bg-surface-container-high focus:outline-none focus:ring-2 focus:ring-secondary shrink-0">
                    <span class="material-symbols-outlined text-[22px]">menu</span>
                </button>
                <span class="font-title-md text-title-md text-on-surface font-semibold truncate">@yield('header-title', 'Operasional Armada RentGo')</span>
                <span class="hidden sm:inline-block px-space-sm py-space-xs rounded-full font-label-sm text-label-sm bg-surface-container-high text-on-surface-variant shrink-0">Admin Console</span>
            </div>

            <div class="flex items-center gap-space-xs md:gap-space-md shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-space-sm py-space-xs rounded-full font-label-sm text-label-sm bg-secondary text-on-secondary">
                    <span class="material-symbols-outlined text-[14px]">admin_panel_settings</span>
                    <span>Admin Mode</span>
                </span>

                @auth
                    <div class="flex items-center gap-space-sm pl-space-xs">
                        <div class="w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-md font-bold shrink-0">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden md:flex flex-col leading-none text-left">
                            <span class="font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()->name }}</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">Super Admin</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit"
                                class="px-space-sm py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm transition-colors">
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="w-full pt-16 bg-surface px-margin-mobile lg:px-space-lg min-h-screen">
            <div class="flex flex-col w-full pb-space-xl pt-space-md">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="mb-space-md flex items-center justify-between gap-space-sm p-space-md rounded-xl bg-[#ECFDF5] text-[#065F46] ring-1 ring-[#A7F3D0] shadow-sm">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-[#10B981] text-[20px] shrink-0">check_circle</span>
                            <span class="font-label-md text-label-md">{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 rounded-lg hover:bg-[#D1FAE5] shrink-0">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="mb-space-md flex items-center justify-between gap-space-sm p-space-md rounded-xl bg-error-container text-on-error-container ring-1 ring-error/20 shadow-sm">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-error text-[20px] shrink-0">error</span>
                            <span class="font-label-md text-label-md">{{ session('error') }}</span>
                        </div>
                        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 rounded-lg hover:bg-error/10 shrink-0">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
