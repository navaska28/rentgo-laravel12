@extends('layouts.admin')

@section('title', 'Kelola Operasional & Pengembalian')
@section('header-title', 'Kelola Operasional & Pengembalian Armada')

@section('content')
<div class="flex flex-col w-full pb-space-xl">
    <!-- Top Operational Metric Highlight Bar (Uniform Height Cards) -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md py-space-md items-stretch">
        <div class="h-full bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Armada</span>
                <span class="p-space-xs rounded-lg bg-secondary-container/10 text-secondary">
                    <span class="material-symbols-outlined text-[20px]">directions_car</span>
                </span>
            </div>
            <div class="mt-space-sm flex items-baseline gap-space-sm">
                <span class="font-headline-lg text-headline-lg text-on-surface font-bold">{{ $stats['total_vehicles'] }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Unit Terdaftar</span>
            </div>
            <div class="mt-space-xs flex flex-wrap items-center justify-between gap-2 text-on-surface-variant font-body-sm">
                <span>Tersedia: <strong class="text-on-surface">{{ $stats['available_vehicles'] }}</strong></span>
                <span>Disewa: <strong class="text-secondary">{{ $stats['rented_vehicles'] }}</strong></span>
                <span>Servis: <strong class="text-error">{{ $stats['maintenance_vehicles'] }}</strong></span>
            </div>
        </div>

        <div class="h-full bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Menunggu Verifikasi</span>
                <span class="p-space-xs rounded-lg bg-[#FFFBEB] text-[#B45309]">
                    <span class="material-symbols-outlined text-[20px]">fact_check</span>
                </span>
            </div>
            <div class="mt-space-sm flex items-baseline gap-space-sm">
                <span class="font-headline-lg text-headline-lg text-on-surface font-bold">{{ $stats['pending_payments_count'] }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Pembayaran</span>
            </div>
            <p class="font-body-sm text-on-surface-variant mt-space-xs">Konfirmasi bayar agar sewa menjadi ongoing.</p>
        </div>

        <div class="h-full bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Sewa Aktif (Ongoing)</span>
                <span class="p-space-xs rounded-lg bg-secondary-fixed text-secondary">
                    <span class="material-symbols-outlined text-[20px]">assignment_return</span>
                </span>
            </div>
            <div class="mt-space-sm flex items-baseline gap-space-sm">
                <span class="font-headline-lg text-headline-lg text-secondary font-bold">{{ $stats['ongoing_returns_count'] }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Siap Check-In</span>
            </div>
            <p class="font-body-sm text-on-surface-variant mt-space-xs">Proses inspeksi fisik &amp; hitung denda otomatis.</p>
        </div>

        <div class="h-full bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pendapatan Lunas</span>
                <span class="p-space-xs rounded-lg bg-tertiary-fixed/40 text-on-tertiary-container">
                    <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                </span>
            </div>
            <div class="mt-space-sm">
                <span class="font-headline-sm text-headline-sm text-on-surface font-bold">
                    Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}
                </span>
            </div>
            <p class="font-body-sm text-on-surface-variant mt-space-xs">Akumulasi pembayaran terverifikasi.</p>
        </div>
    </section>

    <!-- Interactive Operations Control Bar & Tabs -->
    <section class="mt-space-sm bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
        <div class="flex items-center gap-space-xs overflow-x-auto scrollbar-none pb-space-md border-b border-surface-container" id="opsTabGroup">
            <button type="button" data-tab="pengembalian"
                    class="ops-tab-btn px-space-md py-space-sm rounded-lg font-label-md text-label-md bg-secondary text-on-secondary shadow-sm flex items-center gap-space-xs whitespace-nowrap shrink-0">
                <span>Pengembalian Unit (Ongoing)</span>
                <span class="px-2 py-0.5 rounded-full bg-surface-container-lowest/25 text-[11px] font-bold">{{ $ongoingRentals->count() }}</span>
            </button>
            <button type="button" data-tab="verifikasi"
                    class="ops-tab-btn px-space-md py-space-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container flex items-center gap-space-xs whitespace-nowrap shrink-0">
                <span>Verifikasi Pembayaran</span>
                <span class="px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-[11px] font-bold">{{ $pendingPayments->count() }}</span>
            </button>
            <button type="button" data-tab="armada"
                    class="ops-tab-btn px-space-md py-space-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container whitespace-nowrap shrink-0">
                <span>Semua Kendaraan ({{ $vehicles->count() }})</span>
            </button>
            <button type="button" data-tab="riwayat"
                    class="ops-tab-btn px-space-md py-space-sm rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container whitespace-nowrap shrink-0">
                <span>Riwayat Pengembalian ({{ $recentReturns->count() }})</span>
            </button>
        </div>

        <!-- TAB 1: Ongoing Rentals Ready for Return Inspection -->
        <div id="tab-pengembalian" class="ops-tab-panel pt-space-md">
            <div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
                <table class="w-full min-w-[780px] text-left font-body-sm text-body-sm">
                    <thead class="bg-surface-container text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                        <tr>
                            <th class="py-space-md px-space-md">Booking</th>
                            <th class="py-space-md px-space-md">Unit &amp; Plat</th>
                            <th class="py-space-md px-space-md">Penyewa</th>
                            <th class="py-space-md px-space-md">Batas Pengembalian</th>
                            <th class="py-space-md px-space-md">Status Waktu</th>
                            <th class="py-space-md px-space-md text-right">Aksi Pengembalian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @forelse($ongoingRentals as $rental)
                            @php
                                $isOverdue = now()->greaterThan($rental->end_date);
                                $overdueDays = $isOverdue ? (int) ceil($rental->end_date->diffInMinutes(now()) / (60 * 24)) : 0;
                            @endphp
                            <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                                <td class="py-space-md px-space-md whitespace-nowrap">
                                    <span class="font-mono font-bold text-secondary">#{{ $rental->booking_code }}</span>
                                    <span class="block text-[11px] text-on-surface-variant">Tarif: Rp {{ number_format($rental->vehicle->daily_rate, 0, ',', '.') }}/hari</span>
                                </td>
                                <td class="py-space-md px-space-md">
                                    <div class="font-semibold text-on-surface">{{ $rental->vehicle->brand }} {{ $rental->vehicle->model }}</div>
                                    <span class="font-mono text-[12px] px-2 py-0.5 rounded bg-surface-container">{{ $rental->vehicle->plate_number }}</span>
                                </td>
                                <td class="py-space-md px-space-md">
                                    <div class="font-semibold">{{ $rental->user->name }}</div>
                                    <div class="text-[12px] text-on-surface-variant">{{ $rental->user->phone ?? $rental->user->email }}</div>
                                </td>
                                <td class="py-space-md px-space-md whitespace-nowrap">
                                    <div class="font-semibold">{{ $rental->end_date->format('d M Y, H:i') }} WIB</div>
                                    <div class="text-[11px] text-on-surface-variant">Deposit: Rp {{ number_format($rental->deposit_amount, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-space-md px-space-md">
                                    @if($isOverdue)
                                        <x-status-badge status="pending_payment" :label="'Telat ' . $overdueDays . ' Hari'" />
                                    @else
                                        <x-status-badge status="available" label="Dalam Jadwal" />
                                    @endif
                                </td>
                                <td class="py-space-md px-space-md text-right whitespace-nowrap">
                                    <button type="button"
                                            onclick="openReturnModal(this)"
                                            data-action="{{ route('admin.returns.store', $rental) }}"
                                            data-booking="{{ $rental->booking_code }}"
                                            data-vehicle="{{ $rental->vehicle->brand }} {{ $rental->vehicle->model }} ({{ $rental->vehicle->plate_number }})"
                                            data-customer="{{ $rental->user->name }}"
                                            data-end-iso="{{ $rental->end_date->format('Y-m-d\TH:i') }}"
                                            data-end-label="{{ $rental->end_date->format('d M Y, H:i') }} WIB"
                                            data-daily-rate="{{ (int) $rental->vehicle->daily_rate }}"
                                            data-deposit="{{ (int) $rental->deposit_amount }}"
                                            class="px-space-md py-space-xs bg-secondary text-on-secondary rounded-lg font-label-md text-label-md font-semibold hover:bg-secondary-container transition-all inline-flex items-center gap-1 shadow-sm">
                                        <span class="material-symbols-outlined text-[18px]">assignment_return</span>
                                        <span>Periksa &amp; Selesaikan</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-space-xl text-center text-on-surface-variant">
                                    Tidak ada unit yang sedang disewa (ongoing) saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: Pending Payments Verification -->
        <div id="tab-verifikasi" class="ops-tab-panel hidden pt-space-md">
            <div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
                <table class="w-full min-w-[780px] text-left font-body-sm text-body-sm">
                    <thead class="bg-surface-container text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                        <tr>
                            <th class="py-space-md px-space-md">Kode Bayar &amp; Booking</th>
                            <th class="py-space-md px-space-md">Customer</th>
                            <th class="py-space-md px-space-md">Unit Kendaraan</th>
                            <th class="py-space-md px-space-md">Metode &amp; Bukti</th>
                            <th class="py-space-md px-space-md">Status</th>
                            <th class="py-space-md px-space-md">Nominal</th>
                            <th class="py-space-md px-space-md text-right">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @forelse($pendingPayments as $payment)
                            <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                                <td class="py-space-md px-space-md whitespace-nowrap">
                                    <div class="font-mono font-bold text-secondary">{{ $payment->payment_code }}</div>
                                    <div class="font-mono text-[12px] text-on-surface-variant">#{{ $payment->rental->booking_code }}</div>
                                </td>
                                <td class="py-space-md px-space-md">
                                    <div class="font-semibold">{{ $payment->rental->user->name }}</div>
                                    <div class="text-[12px] text-on-surface-variant">{{ $payment->rental->user->email }}</div>
                                </td>
                                <td class="py-space-md px-space-md">
                                    <div class="font-semibold">{{ $payment->rental->vehicle->brand }} {{ $payment->rental->vehicle->model }}</div>
                                    <div class="font-mono text-[12px] text-on-surface-variant">{{ $payment->rental->vehicle->plate_number }}</div>
                                </td>
                                <td class="py-space-md px-space-md">
                                    <span class="px-2 py-0.5 rounded bg-surface-container font-label-sm uppercase">
                                        {{ str_replace('_', ' ', $payment->payment_method) }}
                                    </span>
                                    @if($payment->proof_url)
                                        <a href="{{ asset('storage/' . $payment->proof_url) }}" target="_blank" class="block text-secondary hover:underline text-[12px] mt-1">
                                            Lihat Bukti Bayar
                                        </a>
                                    @endif
                                </td>
                                <td class="py-space-md px-space-md">
                                    <x-status-badge status="pending_payment" />
                                </td>
                                <td class="py-space-md px-space-md font-bold text-on-surface whitespace-nowrap">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-space-md px-space-md text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-space-md py-space-xs bg-secondary text-on-secondary rounded-lg font-label-md text-label-md font-semibold hover:bg-secondary-container inline-flex items-center gap-1 shadow-sm">
                                            <span class="material-symbols-outlined text-[18px]">fact_check</span>
                                            <span>Verifikasi &amp; Mulai Sewa</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-space-xl text-center text-on-surface-variant">
                                    Semua pembayaran telah diverifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: Fleet Inventory -->
        <div id="tab-armada" class="ops-tab-panel hidden pt-space-md">
            <div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
                <table class="w-full min-w-[780px] text-left font-body-sm text-body-sm">
                    <thead class="bg-surface-container text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                        <tr>
                            <th class="py-space-md px-space-md">Unit Kendaraan</th>
                            <th class="py-space-md px-space-md">Plat Nomor</th>
                            <th class="py-space-md px-space-md">Kategori</th>
                            <th class="py-space-md px-space-md">Tarif / Hari</th>
                            <th class="py-space-md px-space-md">Status</th>
                            <th class="py-space-md px-space-md text-center">Total Trip</th>
                            <th class="py-space-md px-space-md text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @foreach($vehicles as $vehicle)
                            <tr class="hover:bg-surface-container-lowest/80">
                                <td class="py-space-md px-space-md">
                                    <div class="flex items-center gap-space-sm">
                                        <div class="w-20 rounded-lg overflow-hidden shrink-0">
                                            <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" iconSize="text-[22px]" />
                                        </div>
                                        <span class="font-semibold">{{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})</span>
                                    </div>
                                </td>
                                <td class="py-space-md px-space-md font-mono font-semibold whitespace-nowrap">{{ $vehicle->plate_number }}</td>
                                <td class="py-space-md px-space-md">{{ $vehicle->category?->name }}</td>
                                <td class="py-space-md px-space-md font-semibold whitespace-nowrap">Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}</td>
                                <td class="py-space-md px-space-md">
                                    <x-status-badge :status="$vehicle->status" />
                                </td>
                                <td class="py-space-md px-space-md text-center font-bold">{{ $vehicle->rentals_count }}x</td>
                                <td class="py-space-md px-space-md text-right whitespace-nowrap">
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                       class="px-space-sm py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg font-label-sm font-semibold inline-flex items-center gap-1 transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                        <span>Edit</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: Completed Returns History -->
        <div id="tab-riwayat" class="ops-tab-panel hidden pt-space-md">
            <div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
                <table class="w-full min-w-[780px] text-left font-body-sm text-body-sm">
                    <thead class="bg-surface-container text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                        <tr>
                            <th class="py-space-md px-space-md">Booking</th>
                            <th class="py-space-md px-space-md">Unit &amp; Customer</th>
                            <th class="py-space-md px-space-md">Tgl Kembali Aktual</th>
                            <th class="py-space-md px-space-md">Keterlambatan</th>
                            <th class="py-space-md px-space-md">Denda Telat &amp; Total</th>
                            <th class="py-space-md px-space-md">Status</th>
                            <th class="py-space-md px-space-md">Refund Deposit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @forelse($recentReturns as $return)
                            <tr>
                                <td class="py-space-md px-space-md font-mono font-bold text-secondary whitespace-nowrap">
                                    #{{ $return->rental->booking_code }}
                                </td>
                                <td class="py-space-md px-space-md">
                                    <div class="font-semibold">{{ $return->rental->vehicle->brand }} {{ $return->rental->vehicle->model }}</div>
                                    <div class="text-[12px] text-on-surface-variant">{{ $return->rental->user->name }}</div>
                                </td>
                                <td class="py-space-md px-space-md whitespace-nowrap">{{ $return->returned_at->format('d M Y, H:i') }} WIB</td>
                                <td class="py-space-md px-space-md whitespace-nowrap">
                                    {{ $return->late_days }} Hari ({{ $return->late_hours }} Jam)
                                </td>
                                <td class="py-space-md px-space-md whitespace-nowrap">
                                    <div class="font-semibold {{ $return->total_penalty > 0 ? 'text-error' : 'text-on-surface' }}">
                                        Rp {{ number_format($return->total_penalty, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[11px] text-on-surface-variant">Telat: Rp {{ number_format($return->late_fee, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-space-md px-space-md">
                                    <x-status-badge status="completed" />
                                </td>
                                <td class="py-space-md px-space-md font-bold text-[#059669] whitespace-nowrap">
                                    Rp {{ number_format($return->deposit_refunded, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-space-xl text-center text-on-surface-variant">
                                    Belum ada catatan pengembalian kendaraan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- MODAL: Form Inspeksi & Pengembalian Kendaraan -->
<div id="inspectionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-on-surface/50 backdrop-blur-sm p-margin-mobile md:p-space-md">
    <form id="returnForm" method="POST" action=""
          class="bg-surface-container-lowest rounded-xl shadow-xl w-full max-w-4xl max-h-[92vh] flex flex-col overflow-hidden">
        @csrf
        <div class="px-space-md md:px-space-lg py-space-md bg-surface-container flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm min-w-0">
                <span class="p-space-xs rounded-lg bg-secondary text-on-secondary shrink-0">
                    <span class="material-symbols-outlined text-[22px]">assignment_turned_in</span>
                </span>
                <div class="min-w-0">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Form Inspeksi &amp; Pengembalian Kendaraan</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate">Hitung otomatis late_days &amp; late_fee dan pulihkan status armada.</p>
                </div>
            </div>
            <button type="button" onclick="closeInspectionModal()" aria-label="Tutup modal" class="p-space-xs rounded-full hover:bg-surface-container-highest text-on-surface-variant shrink-0">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
        </div>

        <div class="p-space-md md:p-space-lg overflow-y-auto space-y-space-lg flex-1">
            <!-- Identifikasi Transaksi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md bg-surface-container-low p-space-md rounded-xl">
                <div>
                    <label for="modalBookingId" class="block font-label-md text-label-md text-on-surface-variant mb-1">Kode Booking</label>
                    <input id="modalBookingId" type="text" readonly class="w-full px-space-md py-2 rounded-lg bg-surface-container-highest text-on-surface font-mono font-semibold text-body-sm border-0" />
                </div>
                <div>
                    <label for="modalCarName" class="block font-label-md text-label-md text-on-surface-variant mb-1">Unit Kendaraan &amp; Plat</label>
                    <input id="modalCarName" type="text" readonly class="w-full px-space-md py-2 rounded-lg bg-surface-container-highest text-on-surface font-semibold text-body-sm border-0" />
                </div>
                <div>
                    <label for="modalCustomerName" class="block font-label-md text-label-md text-on-surface-variant mb-1">Nama Penyewa</label>
                    <input id="modalCustomerName" type="text" readonly class="w-full px-space-md py-2 rounded-lg bg-surface-container-highest text-on-surface font-semibold text-body-sm border-0" />
                </div>
            </div>

            <!-- Waktu Pengembalian & Deteksi Keterlambatan -->
            <div class="bg-surface-container-low p-space-md rounded-xl space-y-space-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-title-sm text-title-sm text-on-surface font-bold">1. Waktu Pengembalian &amp; Perhitungan Keterlambatan</span>
                    <span id="delayBadge" class="px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-[#ECFDF5] text-[#065F46] font-bold">Tepat Waktu</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md text-body-sm">
                    <div>
                        <span class="text-on-surface-variant block text-[12px] mb-1">Batas Pengembalian Kontrak (end_date):</span>
                        <span id="modalEndDateLabel" class="font-semibold text-on-surface block py-2">-</span>
                    </div>
                    <div>
                        <label for="returnedAtInput" class="text-on-surface-variant block text-[12px] mb-1">Waktu Pengembalian Aktual (returned_at):</label>
                        <input id="returnedAtInput" name="returned_at" type="datetime-local" required onchange="recalculatePenalties()"
                               class="w-full px-space-md py-2 rounded-lg bg-surface-container-lowest text-on-surface font-semibold text-body-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-secondary" />
                        @error('returned_at')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Inspeksi Fisik -->
            <div class="bg-surface-container-low p-space-md rounded-xl space-y-space-md">
                <span class="font-title-sm text-title-sm text-on-surface font-bold block">2. Checklist Kondisi Fisik &amp; Odometer</span>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg space-y-1.5">
                        <span class="font-label-md text-label-md text-on-surface font-semibold block">Kondisi Bodi</span>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="body_condition" value="clean" checked class="accent-secondary" /> Mulus</label>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="body_condition" value="scratched" class="accent-secondary" /> Baret Halus</label>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="body_condition" value="damaged" class="accent-secondary" /> Rusak / Penyok</label>
                        @error('body_condition')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg space-y-1.5">
                        <span class="font-label-md text-label-md text-on-surface font-semibold block">Kondisi Ban &amp; Velg</span>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="tire_condition" value="normal" checked class="accent-secondary" /> Normal</label>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="tire_condition" value="damaged" class="accent-secondary" /> Bermasalah</label>
                        @error('tire_condition')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg space-y-1.5">
                        <span class="font-label-md text-label-md text-on-surface font-semibold block">Kebersihan Interior</span>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="interior_condition" value="clean" checked class="accent-secondary" /> Bersih</label>
                        <label class="flex items-center gap-2 text-body-sm cursor-pointer"><input type="radio" name="interior_condition" value="dirty" class="accent-secondary" /> Kotor Berat</label>
                        @error('interior_condition')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg">
                        <div class="flex items-center justify-between text-body-sm mb-1">
                            <label for="fuelSlider" class="font-label-md font-semibold">Level BBM / Baterai:</label>
                            <strong id="fuelValDisplay" class="text-secondary">100%</strong>
                        </div>
                        <input id="fuelSlider" name="fuel_level" type="range" min="0" max="100" step="10" value="100" oninput="document.getElementById('fuelValDisplay').innerText = this.value + '%'"
                               class="w-full accent-secondary cursor-pointer" />
                        @error('fuel_level')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg">
                        <label for="odometerInput" class="font-label-md font-semibold block mb-1">Odometer Akhir (km, opsional)</label>
                        <input id="odometerInput" name="odometer_end" type="number" min="0" placeholder="Contoh: 24500"
                               class="w-full px-space-sm py-1.5 rounded bg-surface-container-low text-body-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-secondary" />
                        @error('odometer_end')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Biaya Tambahan & Rekonsiliasi Deposit -->
            <div class="bg-surface-container p-space-md rounded-xl space-y-space-md">
                <span class="font-title-sm text-title-sm text-on-surface font-bold block">3. Rekonsiliasi Denda &amp; Pengembalian Deposit</span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                    <div>
                        <label for="damageFeeInput" class="block font-label-sm text-on-surface-variant mb-1">Biaya Kerusakan / Salon (Rp)</label>
                        <input id="damageFeeInput" name="damage_fee" type="number" min="0" value="0" oninput="recalculatePenalties()"
                               class="w-full px-space-md py-2 rounded-lg bg-surface-container-lowest text-body-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-secondary" />
                        @error('damage_fee')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="fuelFeeInput" class="block font-label-sm text-on-surface-variant mb-1">Biaya Selisih BBM (Rp)</label>
                        <input id="fuelFeeInput" name="fuel_fee" type="number" min="0" value="0" oninput="recalculatePenalties()"
                               class="w-full px-space-md py-2 rounded-lg bg-surface-container-lowest text-body-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-secondary" />
                        @error('fuel_fee')
                            <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                    <div class="space-y-1.5 text-body-sm">
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant">Deposit Awal:</span>
                            <span id="depositInitialText" class="font-semibold text-on-surface">Rp 500.000</span>
                        </div>
                        <div class="flex justify-between text-[#B45309]">
                            <span>Denda Keterlambatan (<span id="lateDaysPreview">0</span> hari):</span>
                            <span id="lateFeeText" class="font-semibold">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant">Total Denda Keseluruhan:</span>
                            <span id="totalPenaltyText" class="font-semibold text-error">Rp 0</span>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest p-space-md rounded-lg flex flex-col justify-center">
                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Sisa Deposit Dikembalikan:</span>
                        <span id="depositRefundText" class="font-headline-md text-headline-md text-secondary font-bold">Rp 500.000</span>
                    </div>
                </div>

                <div>
                    <label for="returnNotes" class="block font-label-sm text-on-surface-variant mb-1">Catatan Pemeriksaan (Opsional)</label>
                    <textarea id="returnNotes" name="notes" rows="2" placeholder="Catatan kondisi kendaraan saat pengembalian..."
                              class="w-full p-space-sm rounded-lg bg-surface-container-lowest text-body-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-secondary resize-none"></textarea>
                    @error('notes')
                        <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="px-space-md md:px-space-lg py-space-md bg-surface-container-low flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-space-sm">
            <button type="button" onclick="closeInspectionModal()"
                    class="px-space-md py-space-sm rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container text-center">
                Batal
            </button>
            <button type="submit"
                    class="px-space-lg py-space-sm rounded-lg font-label-md bg-secondary text-on-secondary hover:bg-secondary-container flex items-center justify-center gap-space-xs shadow-md font-bold">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span>Konfirmasi Pengembalian Selesai</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let currentEndIso = '';
    let currentDailyRate = 0;
    let currentDeposit = 500000;

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    document.querySelectorAll('.ops-tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.ops-tab-btn').forEach((b) => {
                b.classList.remove('bg-secondary', 'text-on-secondary', 'shadow-sm');
                b.classList.add('text-on-surface-variant');
            });
            btn.classList.add('bg-secondary', 'text-on-secondary', 'shadow-sm');
            btn.classList.remove('text-on-surface-variant');

            document.querySelectorAll('.ops-tab-panel').forEach((panel) => panel.classList.add('hidden'));
            document.getElementById('tab-' + btn.dataset.tab)?.classList.remove('hidden');
        });
    });

    window.openReturnModal = function (button) {
        const form = document.getElementById('returnForm');
        form.action = button.dataset.action;

        document.getElementById('modalBookingId').value = '#' + button.dataset.booking;
        document.getElementById('modalCarName').value = button.dataset.vehicle;
        document.getElementById('modalCustomerName').value = button.dataset.customer;
        document.getElementById('modalEndDateLabel').textContent = button.dataset.endLabel;

        currentEndIso = button.dataset.endIso;
        currentDailyRate = parseInt(button.dataset.dailyRate, 10) || 0;
        currentDeposit = parseInt(button.dataset.deposit, 10) || 0;
        document.getElementById('depositInitialText').textContent = formatRupiah(currentDeposit);

        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        document.getElementById('returnedAtInput').value = now.toISOString().slice(0, 16);

        recalculatePenalties();

        const modal = document.getElementById('inspectionModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeInspectionModal = function () {
        const modal = document.getElementById('inspectionModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.recalculatePenalties = function () {
        const returnedVal = document.getElementById('returnedAtInput').value;
        const endDate = new Date(currentEndIso);
        const returnedAt = new Date(returnedVal);

        let lateDays = 0;
        if (!isNaN(endDate) && !isNaN(returnedAt) && returnedAt > endDate) {
            const diffMinutes = (returnedAt - endDate) / (1000 * 60);
            lateDays = Math.ceil(diffMinutes / (60 * 24));
        }

        const lateFee = lateDays * currentDailyRate;
        const damageFee = parseFloat(document.getElementById('damageFeeInput').value) || 0;
        const fuelFee = parseFloat(document.getElementById('fuelFeeInput').value) || 0;
        const totalPenalty = lateFee + damageFee + fuelFee;
        const refund = Math.max(0, currentDeposit - totalPenalty);

        const delayBadge = document.getElementById('delayBadge');
        if (lateDays > 0) {
            delayBadge.className = 'px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-[#FEF3C7] text-[#B45309] font-bold';
            delayBadge.textContent = `Terlambat ${lateDays} Hari`;
        } else {
            delayBadge.className = 'px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-[#ECFDF5] text-[#065F46] font-bold';
            delayBadge.textContent = 'Tepat Waktu';
        }

        document.getElementById('lateDaysPreview').textContent = lateDays;
        document.getElementById('lateFeeText').textContent = formatRupiah(lateFee);
        document.getElementById('totalPenaltyText').textContent = formatRupiah(totalPenalty);
        document.getElementById('depositRefundText').textContent = formatRupiah(refund);
    };
</script>
@endpush
