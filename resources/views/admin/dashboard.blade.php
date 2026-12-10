@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header-title', 'Ringkasan Armada & Transaksi')

@section('content')
<div class="flex flex-col w-full">
    <!-- Top Bar / Action Strip -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md py-space-md">
        <div class="flex flex-col">
            <div class="flex items-center gap-space-xs">
                <span class="w-2.5 h-2.5 rounded-full bg-tertiary-fixed-dim inline-block animate-pulse"></span>
                <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Operasional Armada Real-Time</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">Pusat Kendali Armada &amp; Transaksi</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Pantau distribusi unit, verifikasi pembayaran masuk, dan proses pengembalian kendaraan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-space-sm">
            <a href="{{ route('customer.catalog') }}"
               class="flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-high hover:bg-surface-container text-on-surface rounded-xl font-label-md text-label-md transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">directions_car</span>
                <span>Katalog Publik</span>
            </a>
            <a href="{{ route('admin.operations') }}"
               class="flex items-center gap-space-xs px-space-md py-space-sm bg-secondary text-on-secondary rounded-xl font-label-md text-label-md hover:bg-secondary-container transition-all shadow-md">
                <span class="material-symbols-outlined text-[18px]">assignment_return</span>
                <span>Kelola Pengembalian</span>
            </a>
        </div>
    </div>

    <!-- KPI Grid (Responsive Bento Metrics with Uniform Height) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-md my-space-md items-stretch">
        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Total Armada</span>
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface">
                    <span class="material-symbols-outlined text-[20px]">directions_car</span>
                </div>
            </div>
            <div class="mt-space-sm">
                <div class="flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-bold">{{ $totalVehicles }}</span>
                    <span class="font-label-md text-label-md text-on-surface-variant">Unit</span>
                </div>
                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $categories->count() }} Kategori aktif</span>
            </div>
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Tersedia</span>
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-tertiary-container">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                </div>
            </div>
            <div class="mt-space-sm space-y-1">
                <div class="flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-bold">{{ $availableVehicles }}</span>
                    <span class="font-label-md text-label-md text-on-surface-variant">Unit</span>
                </div>
                <x-status-badge status="available" />
            </div>
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Sedang Disewa</span>
                <div class="w-8 h-8 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[20px]">key</span>
                </div>
            </div>
            <div class="mt-space-sm space-y-1">
                <div class="flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-secondary font-bold">{{ $rentedVehicles }}</span>
                    <span class="font-label-md text-label-md text-on-surface-variant">Unit</span>
                </div>
                <x-status-badge status="rented" />
            </div>
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Maintenance</span>
                <div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface">
                    <span class="material-symbols-outlined text-[20px]">build</span>
                </div>
            </div>
            <div class="mt-space-sm space-y-1">
                <div class="flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-on-surface font-bold">{{ $maintenanceVehicles }}</span>
                    <span class="font-label-md text-label-md text-on-surface-variant">Unit</span>
                </div>
                <x-status-badge status="maintenance" />
            </div>
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Omzet Bulan Ini</span>
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                </div>
            </div>
            <div class="mt-space-sm">
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">
                    Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}
                </div>
                <span class="font-label-sm text-label-sm text-on-tertiary-container">Terverifikasi Lunas</span>
            </div>
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">Perlu Verifikasi</span>
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-error">
                    <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                </div>
            </div>
            <div class="mt-space-sm">
                <div class="flex items-baseline gap-space-xs">
                    <span class="font-headline-lg text-headline-lg text-error font-bold">{{ $pendingPaymentsCount }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Transaksi</span>
                </div>
                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $ongoingRentalsCount }} Sewa Ongoing</span>
            </div>
        </div>
    </div>

    <!-- Actionable Transactions Table -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md md:p-space-lg my-space-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm mb-space-md">
            <div>
                <div class="flex flex-wrap items-center gap-space-xs">
                    <span class="px-space-xs py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase">Antrean Aktif</span>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Transaksi Rental &amp; Verifikasi Pembayaran</h2>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                    Verifikasi pembayaran customer untuk mengaktifkan sewa (`ongoing`) dan mengubah status unit (`rented`).
                </p>
            </div>
            <a href="{{ route('admin.operations') }}" class="font-label-md text-label-md text-secondary hover:underline font-semibold inline-flex items-center gap-1 shrink-0">
                <span>Kelola Pengembalian</span>
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
            <table class="w-full min-w-[840px] text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-space-md px-space-md">Kode Booking</th>
                        <th class="py-space-md px-space-md">Customer</th>
                        <th class="py-space-md px-space-md">Unit Kendaraan</th>
                        <th class="py-space-md px-space-md">Durasi Sewa</th>
                        <th class="py-space-md px-space-md">Total Tagihan</th>
                        <th class="py-space-md px-space-md">Status Rental</th>
                        <th class="py-space-md px-space-md">Pembayaran</th>
                        <th class="py-space-md px-space-md text-right">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20 font-body-sm text-body-sm text-on-surface">
                    @forelse($actionableRentals as $rental)
                        @php
                            $latestPayment = $rental->payments->sortByDesc('id')->first();
                            $rentalBadgeStatus = $rental->status === 'pending' ? 'pending_payment' : ($rental->status === 'confirmed' ? 'booked' : $rental->status);
                            $rentalBadgeLabel = $rental->status === 'confirmed' ? 'Menunggu Verifikasi' : null;
                        @endphp
                        <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                            <td class="py-space-md px-space-md whitespace-nowrap">
                                <span class="font-label-md text-label-md text-secondary font-bold font-mono">#{{ $rental->booking_code }}</span>
                                <span class="block font-label-sm text-label-sm text-on-surface-variant">{{ $rental->created_at->format('d M, H:i') }}</span>
                            </td>
                            <td class="py-space-md px-space-md">
                                <div class="font-title-sm text-title-sm font-semibold">{{ $rental->user->name }}</div>
                                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $rental->user->phone ?? $rental->user->email }}</div>
                            </td>
                            <td class="py-space-md px-space-md">
                                <div class="font-title-sm text-title-sm font-semibold">{{ $rental->vehicle->brand }} {{ $rental->vehicle->model }}</div>
                                <div class="font-label-sm text-label-sm text-on-surface-variant font-mono">{{ $rental->vehicle->plate_number }}</div>
                            </td>
                            <td class="py-space-md px-space-md whitespace-nowrap">
                                <div class="font-medium">{{ $rental->start_date->format('d M') }} — {{ $rental->end_date->format('d M Y') }}</div>
                                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $rental->total_days }} Hari • {{ $rental->with_driver ? 'Dengan Supir' : 'Lepas Kunci' }}</div>
                            </td>
                            <td class="py-space-md px-space-md font-title-sm text-title-sm font-bold whitespace-nowrap">
                                Rp {{ number_format($rental->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-space-md px-space-md">
                                <x-status-badge :status="$rentalBadgeStatus" :label="$rentalBadgeLabel" />
                            </td>
                            <td class="py-space-md px-space-md">
                                <x-status-badge :status="$latestPayment?->status ?? 'pending_payment'" />
                            </td>
                            <td class="py-space-md px-space-md text-right whitespace-nowrap">
                                @if($latestPayment && $latestPayment->status === 'pending')
                                    <form method="POST" action="{{ route('admin.payments.verify', $latestPayment) }}" class="inline-block">
                                        @csrf
                                        <button type="submit"
                                                class="px-space-sm py-1.5 bg-secondary text-on-secondary rounded-lg font-label-sm text-label-sm font-semibold hover:bg-secondary-container transition-all inline-flex items-center gap-1 shadow-sm">
                                            <span class="material-symbols-outlined text-[16px]">fact_check</span>
                                            <span>Verifikasi Pembayaran</span>
                                        </button>
                                    </form>
                                @elseif($rental->status === 'ongoing')
                                    <a href="{{ route('admin.operations') }}"
                                       class="px-space-sm py-1.5 bg-surface-container-high hover:bg-surface-container text-on-surface rounded-lg font-label-sm text-label-sm font-semibold inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">assignment_return</span>
                                        <span>Proses Pengembalian</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-space-xl text-center text-on-surface-variant">
                                Belum ada transaksi aktif yang memerlukan tindakan saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Operational Strip -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-space-md my-space-sm items-stretch">
        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
            <h3 class="font-title-sm text-title-sm font-bold text-on-surface mb-space-sm">Distribusi Kategori Armada</h3>
            <div class="space-y-space-xs">
                @foreach($categories as $category)
                    <div class="flex items-center justify-between p-space-xs rounded-lg bg-surface-container-low">
                        <span class="font-body-sm text-body-sm text-on-surface font-medium">{{ $category->name }}</span>
                        <span class="font-label-md text-label-md text-secondary font-bold">{{ $category->vehicles_count }} Unit</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
            <h3 class="font-title-sm text-title-sm font-bold text-on-surface mb-space-sm">Unit Dalam Maintenance</h3>
            @forelse($maintenanceList as $mVehicle)
                <div class="p-space-xs rounded-lg bg-surface-container-low mb-space-xs flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <span class="font-title-sm text-title-sm text-on-surface font-semibold block truncate">{{ $mVehicle->brand }} {{ $mVehicle->model }}</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">{{ $mVehicle->plate_number }}</span>
                    </div>
                    <x-status-badge status="maintenance" />
                </div>
            @empty
                <p class="font-body-sm text-body-sm text-on-surface-variant">Seluruh armada dalam kondisi prima tanpa antrean bengkel.</p>
            @endforelse
        </div>

        <div class="h-full bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-space-sm">
                    <h3 class="font-title-sm text-title-sm font-bold text-on-surface">Deposit Jaminan Aktif</h3>
                    <span class="font-label-sm text-label-sm text-secondary font-bold">{{ $ongoingRentalsCount }} Sewa</span>
                </div>
                <div class="p-space-sm rounded-xl bg-surface-container-low space-y-space-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Total Deposit Tertahan:</span>
                        <span class="font-title-sm text-title-sm text-on-surface font-bold">Rp {{ number_format($totalActiveDeposit, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.operations') }}"
               class="w-full mt-space-md py-2 rounded-lg bg-surface-container-high hover:bg-surface-container text-on-surface font-label-md text-label-md transition-all text-center font-semibold">
                Buka Konsol Pengembalian
            </a>
        </div>
    </div>
</div>
@endsection
