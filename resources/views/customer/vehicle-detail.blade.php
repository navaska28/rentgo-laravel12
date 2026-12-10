@extends('layouts.customer')

@section('title', $vehicle->brand . ' ' . $vehicle->model)

@section('content')
@php
    $isMotor = str_contains($vehicle->category?->slug ?? '', 'motor');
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
                            Form booking disembunyikan untuk akun administrator.
                        </span>
                    </div>
                </div>
                <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                   class="px-space-md py-1.5 rounded-lg bg-secondary text-on-secondary font-label-md text-label-md font-semibold hover:bg-secondary-container transition-colors inline-flex items-center justify-center gap-1.5 shrink-0">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    <span>Edit Kendaraan</span>
                </a>
            </div>
        </div>
    @endif
    <!-- Top Breadcrumb & Metadata Strip -->
    <section class="w-full bg-surface-container-low py-space-sm shadow-sm">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin flex flex-wrap items-center justify-between gap-space-sm">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
                <a class="hover:text-secondary transition-colors" href="{{ route('customer.catalog') }}">Katalog Kendaraan</a>
                <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                <span>{{ $vehicle->category?->name ?? 'Armada' }}</span>
                <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                <span class="text-on-surface font-semibold">{{ $vehicle->brand }} {{ $vehicle->model }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-space-sm">
                <x-status-badge :status="$vehicle->status" />
                <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px] text-secondary">verified</span> Unit {{ $vehicle->year }}
                </span>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Workspace -->
    <section class="w-full py-space-lg">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                <!-- KOLOM KIRI (7 Kolom) -->
                <div class="lg:col-span-7 flex flex-col gap-space-lg min-w-0">
                    <div class="bg-surface-container-lowest p-space-md md:p-space-lg rounded-xl shadow-sm flex flex-col gap-space-xs">
                        <div class="flex flex-wrap items-center justify-between gap-space-sm">
                            <span class="px-space-sm py-1 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase">
                                KATEGORI: {{ $vehicle->category?->name ?? 'ARMADA RENTGO' }}
                            </span>
                            <span class="font-mono font-label-md text-label-md px-space-sm py-1 rounded bg-surface-container text-on-surface">
                                Plat: {{ $vehicle->plate_number }}
                            </span>
                        </div>
                        <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface font-bold tracking-tight">
                            {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})
                        </h1>
                        <p class="font-body-md text-body-md text-on-surface-variant">
                            {{ $vehicle->description ?: 'Kendaraan terawat standar operasional RentGo dengan pemeriksaan 50 titik sebelum serah terima.' }}
                        </p>
                    </div>

                    <!-- Showcase Visual Unit -->
                    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                        <div class="relative rounded-lg overflow-hidden">
                            <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" iconSize="text-[72px]" />

                            <div class="absolute bottom-3 left-3 bg-inverse-surface/85 backdrop-blur-md px-space-sm py-1 rounded text-inverse-on-surface font-label-sm text-label-sm flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">directions_car</span>
                                <span>{{ $vehicle->plate_number }}</span>
                            </div>
                            <span class="absolute top-3 right-3 px-space-sm py-1 rounded-full bg-secondary text-on-secondary font-label-sm text-label-sm shadow-md">
                                {{ ucfirst($vehicle->transmission) }} • {{ ucfirst($vehicle->fuel_type) }}
                            </span>
                        </div>
                    </div>

                    <!-- Spesifikasi Teknis -->
                    <div class="bg-surface-container-lowest p-space-md md:p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
                                <span class="material-symbols-outlined text-secondary">tune</span> Spesifikasi Teknis Unit
                            </h2>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">Inspeksi Grade A+</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-space-sm">
                            <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
                                <div class="flex items-center gap-1.5 text-secondary">
                                    <span class="material-symbols-outlined text-[20px]">settings</span>
                                    <span class="font-label-sm text-label-sm font-semibold">Transmisi</span>
                                </div>
                                <p class="font-title-sm text-title-sm text-on-surface">{{ ucfirst($vehicle->transmission) }}</p>
                            </div>
                            <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
                                <div class="flex items-center gap-1.5 text-secondary">
                                    <span class="material-symbols-outlined text-[20px]">local_gas_station</span>
                                    <span class="font-label-sm text-label-sm font-semibold">Bahan Bakar</span>
                                </div>
                                <p class="font-title-sm text-title-sm text-on-surface">{{ ucfirst($vehicle->fuel_type) }}</p>
                            </div>
                            <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
                                <div class="flex items-center gap-1.5 text-secondary">
                                    <span class="material-symbols-outlined text-[20px]">airline_seat_recline_extra</span>
                                    <span class="font-label-sm text-label-sm font-semibold">Kapasitas</span>
                                </div>
                                <p class="font-title-sm text-title-sm text-on-surface">{{ $vehicle->seat_capacity }} Penumpang</p>
                            </div>
                            <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
                                <div class="flex items-center gap-1.5 text-secondary">
                                    <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                    <span class="font-label-sm text-label-sm font-semibold">Tahun Rilis</span>
                                </div>
                                <p class="font-title-sm text-title-sm text-on-surface">{{ $vehicle->year }}</p>
                            </div>
                            <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
                                <div class="flex items-center gap-1.5 text-secondary">
                                    <span class="material-symbols-outlined text-[20px]">badge</span>
                                    <span class="font-label-sm text-label-sm font-semibold">Nomor Polisi</span>
                                </div>
                                <p class="font-title-sm text-title-sm text-on-surface font-mono">{{ $vehicle->plate_number }}</p>
                            </div>
                            <div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col gap-1">
                                <div class="flex items-center gap-1.5 text-secondary">
                                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                                    <span class="font-label-sm text-label-sm font-semibold">Denda Keterlambatan</span>
                                </div>
                                <p class="font-title-sm text-title-sm text-on-surface">Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}/hari</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kebijakan Rental -->
                    <div class="bg-surface-container-lowest p-space-md md:p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-secondary">gavel</span> Kebijakan &amp; Ketentuan Sewa RentGo
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                            <div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
                                <span class="material-symbols-outlined text-secondary text-[24px] mt-0.5 shrink-0">badge</span>
                                <div>
                                    <h3 class="font-title-sm text-title-sm text-on-surface">Dokumen Wajib Asli</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        Wajib memiliki SIM aktif ({{ $isMotor ? 'SIM C' : 'SIM A' }}) &amp; E-KTP atas nama penyewa saat serah terima unit.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
                                <span class="material-symbols-outlined text-secondary text-[24px] mt-0.5 shrink-0">account_balance_wallet</span>
                                <div>
                                    <h3 class="font-title-sm text-title-sm text-on-surface">Deposit Jaminan Rp 500.000</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        Dikembalikan 100% setelah proses inspeksi pengembalian selesai tanpa denda/kerusakan.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
                                <span class="material-symbols-outlined text-secondary text-[24px] mt-0.5 shrink-0">local_gas_station</span>
                                <div>
                                    <h3 class="font-title-sm text-title-sm text-on-surface">Kebijakan BBM / Daya</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        Unit diserahkan dan dikembalikan pada level bahan bakar/baterai sesuai kondisi awal.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low">
                                <span class="material-symbols-outlined text-secondary text-[24px] mt-0.5 shrink-0">hourglass_bottom</span>
                                <div>
                                    <h3 class="font-title-sm text-title-sm text-on-surface">Penalti Keterlambatan</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                        Keterlambatan melewati `end_date` dihitung otomatis per hari berdasarkan tarif harian unit.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($relatedVehicles->isNotEmpty())
                        <div class="bg-surface-container-lowest p-space-md md:p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Armada Lainnya</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                                @foreach($relatedVehicles as $related)
                                    <a href="{{ route('customer.vehicles.show', $related) }}"
                                       class="h-full p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors flex flex-col justify-between gap-2">
                                        <div>
                                            <span class="font-label-sm text-label-sm text-secondary uppercase">{{ $related->category?->name }}</span>
                                            <h4 class="font-title-sm text-title-sm text-on-surface truncate">{{ $related->brand }} {{ $related->model }}</h4>
                                        </div>
                                        <span class="font-label-md text-label-md text-on-surface font-bold">
                                            Rp {{ number_format($related->daily_rate, 0, ',', '.') }}/hari
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- KOLOM KANAN (5 Kolom): KALKULATOR ESTIMASI & CTA BOOKING -->
                <div class="lg:col-span-5 flex flex-col gap-space-lg lg:sticky lg:top-20 min-w-0">
                    <div class="bg-surface-container-lowest p-space-md md:p-space-lg rounded-xl shadow-lg flex flex-col gap-space-md">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-space-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Tarif Dasar Sewa</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="font-headline-md text-headline-md font-bold text-secondary">
                                        Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}
                                    </span>
                                    <span class="font-label-md text-label-md text-on-surface-variant">/ 24 Jam</span>
                                </div>
                            </div>
                            <x-status-badge :status="$vehicle->status" />
                        </div>

                        @if($isAdminPreview)
                            <div class="bg-secondary-fixed/50 p-space-md rounded-xl space-y-space-sm">
                                <div class="flex items-center gap-space-xs text-on-secondary-fixed">
                                    <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                                    <h3 class="font-title-sm text-title-sm font-bold">Mode Pratinjau Admin</h3>
                                </div>
                                <p class="font-body-sm text-body-sm text-on-secondary-fixed-variant">
                                    Anda sedang login sebagai Admin. Pemesanan unit hanya dapat dilakukan oleh akun Customer. Gunakan tombol di bawah untuk memperbarui data atau status kendaraan ini.
                                </p>
                            </div>

                            <div class="space-y-space-sm pt-space-xs">
                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                   class="w-full py-3.5 px-space-md rounded-lg bg-secondary text-on-secondary font-title-md text-title-md font-bold shadow-md hover:bg-secondary-container transition-all flex items-center justify-center gap-space-xs">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                    <span>Edit Kendaraan di Panel Admin</span>
                                </a>
                                <a href="{{ route('admin.dashboard') }}"
                                   class="w-full py-2.5 px-space-md rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold hover:bg-surface-container-highest transition-colors flex items-center justify-center gap-space-xs">
                                    <span class="material-symbols-outlined text-[18px]">dashboard</span>
                                    <span>Kembali ke Admin Dashboard</span>
                                </a>
                            </div>
                        @else
                            <form method="GET" action="{{ route('customer.booking.create', $vehicle) }}" class="flex flex-col gap-space-md">
                            <div class="flex flex-col gap-space-xs">
                                <label class="font-label-md text-label-md text-on-surface font-semibold">Tipe Layanan Rental</label>
                                <div class="grid grid-cols-2 gap-space-xs p-1 bg-surface-container rounded-lg">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="with_driver" value="0" checked class="sr-only peer" onchange="recalculateEstimator()" />
                                        <div class="py-space-sm px-space-xs rounded font-title-sm text-title-sm text-center transition-all peer-checked:bg-secondary peer-checked:text-on-secondary text-on-surface-variant flex items-center justify-center gap-1.5">
                                            <span class="material-symbols-outlined text-[18px]">key</span> Lepas Kunci
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="with_driver" value="1" class="sr-only peer" onchange="recalculateEstimator()" />
                                        <div class="py-space-sm px-space-xs rounded font-title-sm text-title-sm text-center transition-all peer-checked:bg-secondary peer-checked:text-on-secondary text-on-surface-variant flex items-center justify-center gap-1.5">
                                            <span class="material-symbols-outlined text-[18px]">person</span> Dengan Supir
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-xs">
                                <div class="p-space-sm bg-surface-container-low rounded-lg flex flex-col gap-1 focus-within:ring-2 focus-within:ring-secondary">
                                    <label for="est-start-date" class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Mulai</label>
                                    <input id="est-start-date" name="start_date" type="date"
                                           min="{{ now()->format('Y-m-d') }}" value="{{ now()->format('Y-m-d') }}"
                                           onchange="recalculateEstimator()"
                                           class="bg-transparent font-title-sm text-title-sm text-on-surface border-0 p-0 focus:ring-0" />
                                </div>
                                <div class="p-space-sm bg-surface-container-low rounded-lg flex flex-col gap-1 focus-within:ring-2 focus-within:ring-secondary">
                                    <label for="est-end-date" class="font-label-sm text-label-sm text-on-surface-variant">Tanggal Selesai</label>
                                    <input id="est-end-date" name="end_date" type="date"
                                           min="{{ now()->addDay()->format('Y-m-d') }}" value="{{ now()->addDays(2)->format('Y-m-d') }}"
                                           onchange="recalculateEstimator()"
                                           class="bg-transparent font-title-sm text-title-sm text-on-surface border-0 p-0 focus:ring-0" />
                                </div>
                            </div>

                            <label class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
                                <input id="est-insurance" name="extra_insurance" value="1" checked type="checkbox" onchange="recalculateEstimator()"
                                       class="mt-1 w-4 h-4 rounded text-secondary focus:ring-secondary cursor-pointer" />
                                <div class="flex flex-col flex-1 leading-snug">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-title-sm text-title-sm text-on-surface font-semibold">Proteksi Ekstra All-Risk</span>
                                        <span class="font-label-sm text-label-sm font-bold text-on-surface shrink-0">Rp 75.000/hari</span>
                                    </div>
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">Perlindungan lecet bodi &amp; risiko kecelakaan.</span>
                                </div>
                            </label>

                            <div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-xs">
                                <span class="font-label-md text-label-md text-on-surface font-bold">Estimasi Biaya Sewa (<span id="est-days-label">2</span> Hari)</span>
                                <div class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant pt-1">
                                    <div class="flex items-center justify-between">
                                        <span>Sewa Unit</span>
                                        <span class="font-medium text-on-surface" id="est-base-cost">Rp {{ number_format($vehicle->daily_rate * 2, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between hidden" id="est-driver-row">
                                        <span>Jasa Supir</span>
                                        <span class="font-medium text-on-surface" id="est-driver-cost">Rp 0</span>
                                    </div>
                                    <div class="flex items-center justify-between" id="est-ins-row">
                                        <span>Proteksi Asuransi</span>
                                        <span class="font-medium text-on-surface" id="est-ins-cost">Rp 150.000</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span>Deposit Jaminan (Refundable)</span>
                                        <span class="font-medium text-on-surface">Rp 500.000</span>
                                    </div>
                                </div>
                                <div class="mt-space-sm pt-space-sm bg-surface-container-lowest p-space-sm rounded-lg flex items-center justify-between shadow-sm">
                                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Estimasi Total</span>
                                    <span class="font-headline-md text-headline-md font-bold text-secondary" id="est-grand-total">
                                        Rp {{ number_format(($vehicle->daily_rate * 2) + 150000 + 500000, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            @if($vehicle->status === 'available')
                                <button type="submit"
                                        class="w-full py-3.5 px-space-md rounded-lg bg-secondary text-on-secondary font-title-md text-title-md font-bold shadow-md hover:opacity-95 transition-all flex items-center justify-center gap-space-xs">
                                    <span class="material-symbols-outlined text-[20px]">calendar_add_on</span>
                                    <span>Lanjut ke Form Booking</span>
                                </button>
                            @else
                                <button type="button" disabled
                                        class="w-full py-3.5 px-space-md rounded-lg bg-surface-container-high text-on-surface-variant font-title-md text-title-md font-bold cursor-not-allowed">
                                    Unit Sedang Tidak Tersedia
                                </button>
                            @endif
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@unless($isAdminPreview)
@push('scripts')
<script>
    (function () {
        const dailyRate = {{ (int) $vehicle->daily_rate }};
        const driverRate = 150000;
        const insuranceRate = 75000;
        const deposit = 500000;

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        window.recalculateEstimator = function () {
            const startInput = document.getElementById('est-start-date');
            if (!startInput) {
                return;
            }
            const startVal = startInput.value;
            const endVal = document.getElementById('est-end-date').value;
            const start = new Date(startVal);
            const end = new Date(endVal);
            let days = Math.round((end - start) / (1000 * 60 * 60 * 24));
            if (isNaN(days) || days < 1) {
                days = 1;
            }

            const withDriver = document.querySelector("input[name='with_driver']:checked")?.value === '1';
            const withInsurance = document.getElementById('est-insurance').checked;

            const baseCost = dailyRate * days;
            const driverCost = withDriver ? driverRate * days : 0;
            const insCost = withInsurance ? insuranceRate * days : 0;
            const total = baseCost + driverCost + insCost + deposit;

            document.getElementById('est-days-label').textContent = days;
            document.getElementById('est-base-cost').textContent = formatRupiah(baseCost);

            const driverRow = document.getElementById('est-driver-row');
            if (withDriver) {
                driverRow.classList.remove('hidden');
                document.getElementById('est-driver-cost').textContent = formatRupiah(driverCost);
            } else {
                driverRow.classList.add('hidden');
            }

            const insRow = document.getElementById('est-ins-row');
            if (withInsurance) {
                insRow.classList.remove('hidden');
                document.getElementById('est-ins-cost').textContent = formatRupiah(insCost);
            } else {
                insRow.classList.add('hidden');
            }

            document.getElementById('est-grand-total').textContent = formatRupiah(total);
        };

        recalculateEstimator();
    })();
</script>
@endpush
@endunless
