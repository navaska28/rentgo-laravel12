@extends('layouts.customer')

@section('title', 'Katalog Rental Mobil & Motor')

@section('content')
@php
    $isAdminPreview = auth()->check() && auth()->user()->role === 'admin';
@endphp
<div class="flex flex-col w-full">
    @if($isAdminPreview)
        <div class="w-full bg-secondary-fixed/70 border-b border-secondary/20">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin py-space-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-secondary text-[20px]">visibility</span>
                    <div>
                        <span class="font-title-sm text-title-sm text-on-secondary-fixed font-bold">Mode Pratinjau Admin</span>
                        <span class="font-body-sm text-body-sm text-on-secondary-fixed-variant block sm:inline sm:ml-2">
                            Anda melihat katalog dalam mode pratinjau. Fitur booking dinonaktifkan untuk akun admin.
                        </span>
                    </div>
                </div>
                <a href="{{ route('admin.operations') }}"
                   class="px-space-md py-1.5 rounded-lg bg-secondary text-on-secondary font-label-md text-label-md font-semibold hover:bg-secondary-container transition-colors inline-flex items-center justify-center gap-1.5 shrink-0">
                    <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                    <span>Kelola di Panel Admin</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Interactive Rental Search Command Center -->
    <section class="w-full bg-gradient-to-b from-surface-container-high/60 via-surface to-surface pb-space-xl">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
            <div class="pt-space-lg pb-space-md flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
                <div>
                    <div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-secondary/10 text-secondary mb-space-xs">
                        <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                        <span class="font-label-sm text-label-sm uppercase tracking-wider">Armada Resmi Terverifikasi {{ date('Y') }}</span>
                    </div>
                    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface tracking-tight">
                        Katalog Rental Mobil &amp; Motor
                    </h1>
                    <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mt-1">
                        Pilih kendaraan terawat dengan proteksi komprehensif, harga transparan, dan jaminan unit pengganti instan.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-space-sm text-on-surface-variant font-label-md text-label-md">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px] text-on-tertiary-container">verified</span>
                        {{ $vehicles->where('status', 'available')->count() }} Unit Siap Jalan
                    </span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px] text-secondary">category</span>
                        {{ $categories->count() }} Kategori
                    </span>
                </div>
            </div>

            <!-- Quick Search Widget Bar -->
            <div class="w-full bg-surface-container-lowest rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] p-space-md md:p-space-lg transition-all">
                <div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-md mb-space-md bg-surface-container-low/50 -mx-space-md -mt-space-md px-space-md pt-space-md rounded-t-xl">
                    <div class="flex flex-wrap items-center gap-1 bg-surface-container p-1 rounded-lg">
                        <button class="px-space-sm md:px-space-md py-1.5 rounded-md font-label-md text-label-md bg-surface-container-lowest text-secondary shadow-sm transition-all flex items-center gap-1.5"
                                id="type-all" onclick="setQuickType('all')" type="button">
                            <span class="material-symbols-outlined text-[16px]">commute</span> Semua Unit
                        </button>
                        <button class="px-space-sm md:px-space-md py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5"
                                id="type-car" onclick="setQuickType('car')" type="button">
                            <span class="material-symbols-outlined text-[16px]">directions_car</span> Mobil
                        </button>
                        <button class="px-space-sm md:px-space-md py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5"
                                id="type-bike" onclick="setQuickType('bike')" type="button">
                            <span class="material-symbols-outlined text-[16px]">two_wheeler</span> Motor
                        </button>
                    </div>
                    @unless($isAdminPreview)
                        <div class="flex flex-wrap items-center gap-space-xs bg-surface-container-lowest p-1 rounded-lg shadow-sm">
                            <label class="flex items-center gap-1.5 px-space-sm py-1 rounded cursor-pointer text-on-surface font-label-sm text-label-sm">
                                <input checked class="accent-secondary w-4 h-4 cursor-pointer" name="service_mode" type="radio" value="0" />
                                <span>Lepas Kunci</span>
                            </label>
                            <label class="flex items-center gap-1.5 px-space-sm py-1 rounded cursor-pointer text-on-surface font-label-sm text-label-sm">
                                <input class="accent-secondary w-4 h-4 cursor-pointer" name="service_mode" type="radio" value="1" />
                                <span>Dengan Sopir (+Rp 150k)</span>
                            </label>
                        </div>
                    @endunless
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                    <div class="flex flex-col gap-1 bg-surface-container-low/70 hover:bg-surface-container-low p-space-sm rounded-lg transition-colors focus-within:ring-2 focus-within:ring-secondary focus-within:bg-surface-container-lowest">
                        <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="quick-search">
                            <span class="material-symbols-outlined text-[16px] text-secondary">search</span> Cari Merk / Model
                        </label>
                        <input id="quick-search" oninput="filterArmada()" type="text" placeholder="Avanza, Zenix, NMAX..."
                               class="bg-transparent font-title-sm text-title-sm text-on-surface outline-none border-0 p-0 focus:ring-0" />
                    </div>
                    <div class="flex flex-col gap-1 bg-surface-container-low/70 hover:bg-surface-container-low p-space-sm rounded-lg transition-colors focus-within:ring-2 focus-within:ring-secondary focus-within:bg-surface-container-lowest">
                        <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="quick-start-date">
                            <span class="material-symbols-outlined text-[16px] text-secondary">event_upcoming</span> Tanggal Mulai
                        </label>
                        <input id="quick-start-date" class="bg-transparent font-title-sm text-title-sm text-on-surface outline-none border-0 p-0 focus:ring-0 cursor-pointer"
                               type="date" min="{{ now()->format('Y-m-d') }}" value="{{ now()->format('Y-m-d') }}" />
                    </div>
                    <div class="flex flex-col gap-1 bg-surface-container-low/70 hover:bg-surface-container-low p-space-sm rounded-lg transition-colors focus-within:ring-2 focus-within:ring-secondary focus-within:bg-surface-container-lowest">
                        <label class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1" for="quick-end-date">
                            <span class="material-symbols-outlined text-[16px] text-secondary">event_available</span> Tanggal Selesai
                        </label>
                        <input id="quick-end-date" class="bg-transparent font-title-sm text-title-sm text-on-surface outline-none border-0 p-0 focus:ring-0 cursor-pointer"
                               type="date" min="{{ now()->addDay()->format('Y-m-d') }}" value="{{ now()->addDays(2)->format('Y-m-d') }}" />
                    </div>
                    <div class="flex items-center">
                        <a href="#fleet-grid-section" onclick="filterArmada()"
                           class="w-full h-full min-h-[50px] bg-secondary hover:bg-secondary/90 text-on-secondary font-title-sm text-title-sm rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-space-xs group">
                            <span class="material-symbols-outlined group-hover:rotate-12 transition-transform">search</span>
                            <span>Lihat {{ $vehicles->count() }} Armada</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Propositions Ribbons -->
    <section class="w-full bg-surface-container-low/60 py-space-md">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-lowest/80 rounded-xl shadow-sm">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary shrink-0">
                        <span class="material-symbols-outlined">health_and_safety</span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-title-sm text-title-sm text-on-surface truncate">Asuransi All Risk</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">Bebas cemas baret &amp; kerusakan</p>
                    </div>
                </div>
                <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-lowest/80 rounded-xl shadow-sm">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary shrink-0">
                        <span class="material-symbols-outlined">support_agent</span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-title-sm text-title-sm text-on-surface truncate">Bantuan Darurat 24 Jam</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">Derek &amp; teknisi siaga di jalan</p>
                    </div>
                </div>
                <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-lowest/80 rounded-xl shadow-sm">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary shrink-0">
                        <span class="material-symbols-outlined">sanitizer</span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-title-sm text-title-sm text-on-surface truncate">Unit Bersih &amp; Terawat</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">Higienis, kabin wangi, bebas bau</p>
                    </div>
                </div>
                <div class="flex items-center gap-space-sm p-space-sm bg-surface-container-lowest/80 rounded-xl shadow-sm">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary shrink-0">
                        <span class="material-symbols-outlined">local_car_wash</span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-title-sm text-title-sm text-on-surface truncate">Bebas Cuci Pengembalian</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">Kembalikan unit tanpa biaya cuci</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Catalog Layout -->
    <section id="fleet-grid-section" class="w-full py-space-xl">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
            <div x-data="{ mobileFiltersOpen: false }" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                <!-- Mobile Filter Toggle Button -->
                <div class="lg:hidden flex items-center justify-between bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                    <button type="button"
                            @click="mobileFiltersOpen = !mobileFiltersOpen"
                            class="flex items-center gap-space-xs font-title-sm text-title-sm text-on-surface">
                        <span class="material-symbols-outlined text-secondary text-[20px]">tune</span>
                        <span>Filter Pencarian Armada</span>
                    </button>
                    <button type="button"
                            @click="mobileFiltersOpen = !mobileFiltersOpen"
                            class="px-space-sm py-1 rounded-lg bg-surface-container text-secondary font-label-sm text-label-sm">
                        <span x-text="mobileFiltersOpen ? 'Tutup' : 'Buka Filter'">Buka Filter</span>
                    </button>
                </div>

                <!-- SIDEBAR FILTER -->
                <aside :class="mobileFiltersOpen ? 'block' : 'hidden lg:block'"
                       class="lg:col-span-3 space-y-space-md lg:sticky lg:top-20">
                    <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
                        <div class="flex items-center justify-between pb-space-sm mb-space-sm bg-surface-container-low/40 -mx-space-lg -mt-space-lg px-space-lg pt-space-md rounded-t-xl">
                            <div class="flex items-center gap-space-xs">
                                <span class="material-symbols-outlined text-[20px] text-secondary">tune</span>
                                <span class="font-title-md text-title-md text-on-surface">Filter Pencarian</span>
                            </div>
                            <button class="font-label-sm text-label-sm text-secondary hover:underline cursor-pointer" onclick="resetFilters()" type="button">
                                Reset
                            </button>
                        </div>

                        <!-- Kategori Kendaraan -->
                        <div class="py-space-sm">
                            <h5 class="font-title-sm text-title-sm text-on-surface mb-space-xs">Kategori Unit</h5>
                            <div class="space-y-1.5">
                                @foreach($categories as $category)
                                    <label class="flex items-center justify-between text-on-surface-variant hover:text-on-surface cursor-pointer py-1 font-body-sm text-body-sm">
                                        <span class="flex items-center gap-2 min-w-0">
                                            <input checked class="accent-secondary rounded focus:ring-secondary" name="cat" onchange="filterArmada()" type="checkbox" value="{{ $category->slug }}" />
                                            <span class="truncate">{{ $category->name }}</span>
                                        </span>
                                        <span class="font-label-sm text-label-sm bg-surface-container px-2 py-0.5 rounded-full shrink-0">{{ $category->vehicles_count }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Rentang Tarif -->
                        <div class="py-space-sm pt-space-md">
                            <div class="flex items-center justify-between mb-space-xs">
                                <h5 class="font-title-sm text-title-sm text-on-surface">Tarif Maksimal</h5>
                                <span class="font-label-md text-label-md text-secondary font-bold" id="price-display">Rp 2.500.000</span>
                            </div>
                            <input class="w-full accent-secondary cursor-pointer bg-surface-container-high h-2 rounded-lg"
                                   id="price-slider" max="2500000" min="150000" oninput="updatePrice(this.value)" step="50000" type="range" value="2500000" />
                            <div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant mt-1">
                                <span>Rp 150k</span>
                                <span>Rp 2.5jt /hari</span>
                            </div>
                        </div>

                        <!-- Status Ketersediaan -->
                        <div class="py-space-sm pt-space-md">
                            <h5 class="font-title-sm text-title-sm text-on-surface mb-space-xs">Status Ketersediaan</h5>
                            <div class="grid grid-cols-1 gap-1.5 font-body-sm text-body-sm">
                                <label class="flex items-center gap-2 cursor-pointer text-on-surface-variant hover:text-on-surface">
                                    <input checked class="accent-secondary" name="status_filter" onchange="filterArmada()" type="radio" value="all" />
                                    <span>Semua Status</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-on-surface-variant hover:text-on-surface">
                                    <input class="accent-secondary" name="status_filter" onchange="filterArmada()" type="radio" value="available" />
                                    <span>Hanya Unit Tersedia</span>
                                </label>
                            </div>
                        </div>

                        <!-- Transmisi -->
                        <div class="py-space-sm pt-space-md">
                            <h5 class="font-title-sm text-title-sm text-on-surface mb-space-xs">Transmisi</h5>
                            <div class="flex flex-wrap items-center gap-2">
                                <button class="trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-secondary text-on-secondary" onclick="setTransFilter('all', this)" type="button">Semua</button>
                                <button class="trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container text-on-surface-variant hover:bg-surface-container-high" onclick="setTransFilter('matic', this)" type="button">Matic</button>
                                <button class="trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container text-on-surface-variant hover:bg-surface-container-high" onclick="setTransFilter('manual', this)" type="button">Manual</button>
                            </div>
                        </div>

                        <!-- Kapasitas Kursi -->
                        <div class="py-space-sm pt-space-md">
                            <h5 class="font-title-sm text-title-sm text-on-surface mb-space-xs">Kapasitas Penumpang</h5>
                            <div class="grid grid-cols-3 gap-space-xs">
                                <button class="seat-pill p-2 text-center rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm" onclick="toggleSeats(2, this)" type="button">2 Org</button>
                                <button class="seat-pill p-2 text-center rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm" onclick="toggleSeats(5, this)" type="button">4-5 Org</button>
                                <button class="seat-pill p-2 text-center rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm" onclick="toggleSeats(7, this)" type="button">7+ Org</button>
                            </div>
                        </div>
                    </div>

                    <div class="p-space-lg bg-primary text-on-primary rounded-xl relative overflow-hidden shadow-md">
                        <div class="relative z-10 space-y-space-xs">
                            <span class="font-label-sm text-label-sm text-tertiary-fixed font-bold uppercase tracking-wider">Layanan Prima RentGo</span>
                            <h4 class="font-headline-sm text-headline-sm">Bebas Biaya Pembatalan</h4>
                            <p class="font-body-sm text-body-sm text-on-primary-container">
                                Pesan armada pilihan Anda dengan kalkulasi biaya transparan dan konfirmasi instan.
                            </p>
                        </div>
                        <div class="absolute -right-12 -bottom-12 w-36 h-36 rounded-full bg-secondary/30 blur-2xl pointer-events-none"></div>
                    </div>
                </aside>

                <!-- FLEET GRID CONTENT AREA -->
                <div class="lg:col-span-9 space-y-space-md min-w-0">
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                        <div class="flex items-center gap-space-sm">
                            <span class="font-title-md text-title-md text-on-surface font-semibold">Armada Tersedia</span>
                            <span id="vehicle-count-badge" class="px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">
                                {{ $vehicles->count() }} Armada
                            </span>
                        </div>
                        <div class="flex items-center gap-space-xs">
                            <label for="sort-select" class="font-label-sm text-label-sm text-on-surface-variant">Urutkan:</label>
                            <select id="sort-select" onchange="sortFleet(this.value)"
                                    class="bg-surface-container-low text-on-surface font-label-md text-label-md rounded-lg px-space-sm py-1.5 border-0 focus:ring-2 focus:ring-secondary cursor-pointer">
                                <option value="default">Rekomendasi</option>
                                <option value="price-asc">Tarif Terendah</option>
                                <option value="price-desc">Tarif Tertinggi</option>
                            </select>
                        </div>
                    </div>

                    <div id="fleet-container" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-space-md items-stretch">
                        @foreach($vehicles as $vehicle)
                            @php
                                $categorySlug = $vehicle->category?->slug ?? 'lainnya';
                                $isMotor = str_contains($categorySlug, 'motor');
                            @endphp
                            <article class="vehicle-card h-full flex flex-col bg-surface-container-lowest rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_24px_rgba(0,0,0,0.08)] transition-all duration-300 group overflow-hidden {{ $vehicle->status !== 'available' ? 'opacity-85' : '' }}"
                                     data-category="{{ $categorySlug }}"
                                     data-price="{{ (int) $vehicle->daily_rate }}"
                                     data-seats="{{ $vehicle->seat_capacity }}"
                                     data-status="{{ $vehicle->status }}"
                                     data-trans="{{ $vehicle->transmission }}"
                                     data-type="{{ $isMotor ? 'bike' : 'car' }}"
                                     data-name="{{ strtolower($vehicle->brand . ' ' . $vehicle->model) }}">
                                <div class="relative w-full overflow-hidden">
                                    <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" imgClass="group-hover:scale-105 transition-transform duration-500" />

                                    <div class="absolute top-3 right-3">
                                        <x-status-badge :status="$vehicle->status" class="shadow-sm" />
                                    </div>

                                    <div class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-md bg-on-surface/80 text-surface font-label-sm text-label-sm backdrop-blur-sm">
                                        {{ ucfirst($vehicle->transmission) }}
                                    </div>
                                </div>

                                <div class="p-space-md flex flex-col flex-1 justify-between gap-space-md">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider truncate">
                                                {{ $vehicle->category?->name ?? 'Umum' }}
                                            </span>
                                            <span class="font-label-sm text-label-sm text-on-surface-variant font-medium shrink-0">
                                                {{ $vehicle->year }}
                                            </span>
                                        </div>
                                        <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
                                            {{ $vehicle->brand }} {{ $vehicle->model }}
                                        </h3>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-0.5">
                                            {{ $vehicle->description ?: 'Unit terawat standar RentGo, siap jalan dan diasuransikan.' }}
                                        </p>

                                        <div class="grid grid-cols-3 gap-1.5 mt-space-sm py-space-xs px-2 bg-surface-container-low rounded-lg text-center font-label-sm text-label-sm text-on-surface-variant">
                                            <div class="flex items-center justify-center gap-1 truncate">
                                                <span class="material-symbols-outlined text-[15px]">airline_seat_recline_normal</span>
                                                <span>{{ $vehicle->seat_capacity }} Kursi</span>
                                            </div>
                                            <div class="flex items-center justify-center gap-1 truncate">
                                                <span class="material-symbols-outlined text-[15px]">
                                                    {{ $vehicle->fuel_type === 'listrik' ? 'ev_station' : 'local_gas_station' }}
                                                </span>
                                                <span>{{ ucfirst($vehicle->fuel_type) }}</span>
                                            </div>
                                            <div class="flex items-center justify-center font-mono text-[10px] truncate">
                                                {{ $vehicle->plate_number }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pt-space-sm flex items-center justify-between gap-space-xs border-t border-surface-container-low">
                                        <div class="min-w-0">
                                            <span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai dari</span>
                                            <span class="font-title-md text-title-md text-on-surface font-bold whitespace-nowrap">
                                                Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}
                                                <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">/hr</span>
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <a href="{{ route('customer.vehicles.show', $vehicle) }}"
                                               class="px-3 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors">
                                                Detail
                                            </a>
                                            @if($isAdminPreview)
                                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                                   class="px-3 py-2 rounded-lg bg-secondary hover:bg-secondary/90 text-on-secondary font-label-md text-label-md transition-all shadow-sm inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[16px]">edit</span>
                                                    <span>Edit Unit</span>
                                                </a>
                                            @elseif($vehicle->status === 'available')
                                                <a href="{{ route('customer.booking.create', $vehicle) }}"
                                                   class="px-3 py-2 rounded-lg bg-secondary hover:bg-secondary/90 text-on-secondary font-label-md text-label-md transition-all shadow-sm">
                                                    Sewa
                                                </a>
                                            @else
                                                <button disabled type="button"
                                                        class="px-3 py-2 rounded-lg bg-surface-container-high text-on-surface-variant font-label-md text-label-md cursor-not-allowed">
                                                    Tidak Tersedia
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Empty State -->
                    <div id="empty-state" class="hidden flex-col items-center justify-center text-center p-space-xl bg-surface-container-lowest rounded-xl shadow-sm">
                        <span class="material-symbols-outlined text-[64px] text-on-surface-variant/40 mb-space-sm">directions_car_filled</span>
                        <h4 class="font-headline-sm text-headline-sm text-on-surface">Tidak ada armada yang sesuai kriteria</h4>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-md mt-1">
                            Coba sesuaikan kata kunci, batas tarif maksimal, kategori, atau ubah opsi transmisi pada panel filter.
                        </p>
                        <button class="mt-space-md px-space-lg py-space-sm rounded-lg bg-secondary text-on-secondary font-title-sm text-title-sm" onclick="resetFilters()" type="button">
                            Hapus Semua Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    let activeTransmission = 'all';
    let activeSeatFilter = null;
    let activeQuickType = 'all';
    let maxPriceFilter = 2500000;

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
    }

    function setQuickType(type) {
        activeQuickType = type;
        const buttons = {
            all: document.getElementById('type-all'),
            car: document.getElementById('type-car'),
            bike: document.getElementById('type-bike'),
        };

        Object.values(buttons).forEach((btn) => {
            btn.className = 'px-space-sm md:px-space-md py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5';
        });

        buttons[type].className = 'px-space-sm md:px-space-md py-1.5 rounded-md font-label-md text-label-md bg-surface-container-lowest text-secondary shadow-sm transition-all flex items-center gap-1.5';

        document.querySelectorAll("input[name='cat']").forEach((checkbox) => {
            if (type === 'car') {
                checkbox.checked = !checkbox.value.includes('motor');
            } else if (type === 'bike') {
                checkbox.checked = checkbox.value.includes('motor');
            } else {
                checkbox.checked = true;
            }
        });

        filterArmada();
    }

    function updatePrice(val) {
        maxPriceFilter = parseInt(val, 10);
        document.getElementById('price-display').textContent = formatRupiah(maxPriceFilter);
        filterArmada();
    }

    function setTransFilter(trans, btnElement) {
        activeTransmission = trans;
        document.querySelectorAll('.trans-pill').forEach((btn) => {
            btn.className = 'trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container text-on-surface-variant hover:bg-surface-container-high';
        });
        btnElement.className = 'trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-secondary text-on-secondary';
        filterArmada();
    }

    function toggleSeats(seats, btnElement) {
        if (activeSeatFilter === seats) {
            activeSeatFilter = null;
            btnElement.className = 'seat-pill p-2 text-center rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm';
        } else {
            activeSeatFilter = seats;
            document.querySelectorAll('.seat-pill').forEach((b) => {
                b.className = 'seat-pill p-2 text-center rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm';
            });
            btnElement.className = 'seat-pill p-2 text-center rounded-lg bg-secondary text-on-secondary font-label-sm text-label-sm';
        }
        filterArmada();
    }

    function resetFilters() {
        document.getElementById('quick-search').value = '';
        document.querySelectorAll("input[name='cat']").forEach((c) => {
            c.checked = true;
        });
        document.getElementById('price-slider').value = 2500000;
        maxPriceFilter = 2500000;
        document.getElementById('price-display').textContent = 'Rp 2.500.000';
        document.querySelector("input[name='status_filter'][value='all']").checked = true;

        activeTransmission = 'all';
        document.querySelectorAll('.trans-pill').forEach((btn, idx) => {
            btn.className = idx === 0
                ? 'trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-secondary text-on-secondary'
                : 'trans-pill px-3 py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container text-on-surface-variant hover:bg-surface-container-high';
        });

        activeSeatFilter = null;
        document.querySelectorAll('.seat-pill').forEach((b) => {
            b.className = 'seat-pill p-2 text-center rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm';
        });

        setQuickType('all');
    }

    function filterArmada() {
        const keyword = (document.getElementById('quick-search')?.value || '').trim().toLowerCase();
        const selectedCats = Array.from(document.querySelectorAll("input[name='cat']:checked")).map((c) => c.value);
        const statusMode = document.querySelector("input[name='status_filter']:checked").value;
        const cards = document.querySelectorAll('.vehicle-card');
        let visibleCount = 0;

        cards.forEach((card) => {
            const cat = card.getAttribute('data-category');
            const price = parseInt(card.getAttribute('data-price'), 10);
            const status = card.getAttribute('data-status');
            const trans = card.getAttribute('data-trans');
            const seats = parseInt(card.getAttribute('data-seats'), 10);
            const type = card.getAttribute('data-type');
            const name = card.getAttribute('data-name');

            const matchKeyword = !keyword || name.includes(keyword);
            const matchType = activeQuickType === 'all' || type === activeQuickType;
            const matchCat = selectedCats.includes(cat);
            const matchPrice = price <= maxPriceFilter;
            const matchStatus = statusMode === 'all' || (statusMode === 'available' && status === 'available');
            const matchTrans = activeTransmission === 'all' || trans === activeTransmission;

            let matchSeats = true;
            if (activeSeatFilter === 2) {
                matchSeats = seats <= 2;
            } else if (activeSeatFilter === 5) {
                matchSeats = seats >= 4 && seats <= 5;
            } else if (activeSeatFilter === 7) {
                matchSeats = seats >= 7;
            }

            if (matchKeyword && matchType && matchCat && matchPrice && matchStatus && matchTrans && matchSeats) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        const countBadge = document.getElementById('vehicle-count-badge');
        if (countBadge) {
            countBadge.textContent = `${visibleCount} Armada`;
        }

        const emptyState = document.getElementById('empty-state');
        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
            } else {
                emptyState.classList.add('hidden');
                emptyState.classList.remove('flex');
            }
        }
    }

    function sortFleet(criterion) {
        const container = document.getElementById('fleet-container');
        const cards = Array.from(container.querySelectorAll('.vehicle-card'));

        cards.sort((a, b) => {
            const priceA = parseInt(a.getAttribute('data-price'), 10);
            const priceB = parseInt(b.getAttribute('data-price'), 10);
            if (criterion === 'price-asc') {
                return priceA - priceB;
            }
            if (criterion === 'price-desc') {
                return priceB - priceA;
            }
            return 0;
        });

        cards.forEach((card) => container.appendChild(card));
    }
</script>
@endpush
