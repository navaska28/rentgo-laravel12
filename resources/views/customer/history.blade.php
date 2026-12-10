@extends('layouts.customer')

@section('title', 'Riwayat Sewa & Transaksi')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin py-space-lg w-full flex flex-col gap-space-lg">
        <!-- Top Header & Quick Metrics -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
            <div class="space-y-space-xs">
                <div class="flex flex-wrap items-center gap-space-xs">
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">Portal Riwayat &amp; Pengembalian</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">{{ auth()->user()->email }}</span>
                </div>
                <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface tracking-tight">
                    Riwayat Sewa &amp; Transaksi
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                    Pantau status unit yang sedang Anda sewa, selesaikan pembayaran tertunda, dan lihat riwayat inspeksi pengembalian armada.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-space-xs bg-surface-container-low p-space-xs rounded-xl shadow-sm w-full lg:w-auto">
                <div class="px-space-sm md:px-space-md py-space-xs flex flex-col text-center lg:text-left">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Total</span>
                    <span class="font-title-md text-title-md text-on-surface font-bold">{{ $counts['all'] }}</span>
                </div>
                <div class="px-space-sm md:px-space-md py-space-xs flex flex-col text-center lg:text-left border-x border-surface-container-high">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Aktif</span>
                    <span class="font-title-md text-title-md text-secondary font-bold">{{ $counts['active'] }}</span>
                </div>
                <div class="px-space-sm md:px-space-md py-space-xs flex flex-col text-center lg:text-left">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Selesai</span>
                    <span class="font-title-md text-title-md text-on-tertiary-container font-bold">{{ $counts['completed'] }}</span>
                </div>
            </div>
        </div>

        <!-- Status Tabs Filter Segment -->
        <div class="w-full bg-surface-container-low p-1.5 rounded-xl shadow-sm flex items-center overflow-x-auto scrollbar-none gap-space-xs">
            <button type="button" data-filter="all"
                    class="tab-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md bg-secondary text-on-secondary transition-all whitespace-nowrap flex items-center gap-space-xs shrink-0">
                <span>Semua</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-surface-container-lowest/25 font-bold">{{ $counts['all'] }}</span>
            </button>
            <button type="button" data-filter="active"
                    class="tab-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all whitespace-nowrap flex items-center gap-space-xs shrink-0">
                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                <span>Disewa / Terjadwal</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-secondary-fixed text-on-secondary-fixed font-bold">{{ $counts['active'] }}</span>
            </button>
            <button type="button" data-filter="pending"
                    class="tab-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all whitespace-nowrap flex items-center gap-space-xs shrink-0">
                <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                <span>Menunggu Pembayaran</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#FFFBEB] text-[#92400E] font-bold">{{ $counts['pending'] }}</span>
            </button>
            <button type="button" data-filter="completed"
                    class="tab-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all whitespace-nowrap flex items-center gap-space-xs shrink-0">
                <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                <span>Selesai</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#ECFDF5] text-[#065F46] font-bold">{{ $counts['completed'] }}</span>
            </button>
            <button type="button" data-filter="cancelled"
                    class="tab-btn px-space-md py-space-xs rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all whitespace-nowrap flex items-center gap-space-xs shrink-0">
                <span class="w-2 h-2 rounded-full bg-outline"></span>
                <span>Dibatalkan</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-surface-container font-bold">{{ $counts['cancelled'] }}</span>
            </button>
        </div>

        <!-- Active Vehicle Highlight Banner -->
        @if($activeRental)
            @php
                $activeVehicle = $activeRental->vehicle;
            @endphp
            <section class="w-full bg-surface-container-lowest rounded-xl shadow-md p-space-md md:p-space-lg relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-secondary via-secondary-container to-secondary-fixed"></div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
                    <div class="lg:col-span-4 flex flex-col gap-space-md min-w-0">
                        <div class="relative rounded-lg overflow-hidden">
                            <x-vehicle-image :vehicle="$activeVehicle" aspect="aspect-video" />
                            <div class="absolute top-3 left-3">
                                <x-status-badge :status="$activeRental->status === 'ongoing' ? 'ongoing' : 'booked'"
                                                :label="$activeRental->status === 'ongoing' ? 'Disewa (Aktif)' : 'Menunggu Verifikasi Admin'" />
                            </div>
                        </div>
                        <div class="space-y-space-xs">
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                                {{ $activeVehicle?->brand }} {{ $activeVehicle?->model }} ({{ $activeVehicle?->year }})
                            </h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                No. Booking: <strong class="text-on-surface font-mono">#{{ $activeRental->booking_code }}</strong> • {{ $activeRental->with_driver ? 'Dengan Supir' : 'Lepas Kunci' }}
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-5 flex flex-col gap-space-md min-w-0">
                        <div class="space-y-1">
                            <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Jadwal &amp; Prosedur Pengembalian</span>
                            <h3 class="font-title-md text-title-md text-on-surface font-bold">Detail Periode Sewa Aktif</h3>
                        </div>
                        <div class="bg-surface-container-low rounded-xl p-space-md grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                            <div class="space-y-1">
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Mulai Sewa</span>
                                <p class="font-body-md text-body-md text-on-surface font-semibold">{{ $activeRental->start_date->format('d M Y • H:i') }} WIB</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant">Durasi: {{ $activeRental->total_days }} Hari</p>
                            </div>
                            <div class="space-y-1">
                                <span class="font-label-sm text-label-sm text-error font-semibold">Batas Pengembalian</span>
                                <p class="font-body-md text-body-md text-error font-bold">{{ $activeRental->end_date->format('d M Y • H:i') }} WIB</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant">Denda telat: Rp {{ number_format($activeVehicle?->daily_rate ?? 0, 0, ',', '.') }}/hari</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container">
                            <span class="material-symbols-outlined text-secondary text-[22px] shrink-0 mt-0.5">location_on</span>
                            <div>
                                <p class="font-label-md text-label-md text-on-surface font-bold">Lokasi Serah Terima</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $activeRental->pickup_location }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col items-center bg-surface-container-low rounded-xl p-space-md text-center space-y-space-sm">
                        <span class="font-label-sm text-label-sm text-secondary font-bold tracking-wider uppercase">Handover Pass</span>
                        <h4 class="font-title-sm text-title-sm text-on-surface font-bold">Kode Verifikasi Pool</h4>
                        <div class="p-3 bg-surface-container-lowest rounded-xl shadow-sm flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-[88px] text-on-surface">qr_code_2</span>
                            <span class="font-mono font-bold text-label-sm text-on-surface">{{ $activeRental->booking_code }}</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Tunjukkan kode ini saat pengambilan &amp; pengembalian unit.</p>
                    </div>
                </div>
            </section>
        @endif

        <!-- Section Heading & Search -->
        <div class="pt-space-sm flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
            <div class="space-y-0.5">
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Daftar Transaksi Lengkap</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan seluruh riwayat pemesanan, status pembayaran, dan pengembalian Anda.</p>
            </div>
            <div class="relative w-full md:w-64">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">search</span>
                <input id="history-search" type="text" placeholder="Cari kode booking atau unit..."
                       class="pl-9 pr-space-md py-2 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm shadow-sm border border-outline-variant/30 focus:outline-none focus:ring-2 focus:ring-secondary w-full" />
            </div>
        </div>

        <!-- Responsive Scrollable Table -->
        @if($rentals->isNotEmpty())
            <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider border-b border-surface-container">
                                <th class="py-space-md px-space-md">Booking</th>
                                <th class="py-space-md px-space-md">Armada Kendaraan</th>
                                <th class="py-space-md px-space-md">Jadwal &amp; Lokasi</th>
                                <th class="py-space-md px-space-md">Total &amp; Pembayaran</th>
                                <th class="py-space-md px-space-md">Status</th>
                                <th class="py-space-md px-space-md text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface" id="orders-list">
                            @foreach($rentals as $rental)
                                @php
                                    $vehicle = $rental->vehicle;
                                    $latestPayment = $rental->payments->sortByDesc('id')->first();
                                    $returnRecord = $rental->vehicleReturn;

                                    $filterGroup = match ($rental->status) {
                                        'ongoing', 'confirmed' => 'active',
                                        'pending' => 'pending',
                                        'completed' => 'completed',
                                        default => 'cancelled',
                                    };

                                    $badgeStatus = $rental->status === 'pending' ? 'pending_payment' : ($rental->status === 'confirmed' ? 'booked' : $rental->status);
                                    $badgeLabel = $rental->status === 'confirmed' ? 'Menunggu Verifikasi Admin' : null;
                                @endphp
                                <tr class="order-card hover:bg-surface-container-low/50 transition-colors {{ $rental->status === 'cancelled' ? 'opacity-75' : '' }}"
                                    data-status="{{ $filterGroup }}"
                                    data-search="{{ strtolower($rental->booking_code . ' ' . ($vehicle?->brand ?? '') . ' ' . ($vehicle?->model ?? '')) }}">
                                    <td class="py-space-md px-space-md align-top whitespace-nowrap">
                                        <span class="font-mono font-bold text-secondary block">#{{ $rental->booking_code }}</span>
                                        <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $rental->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="py-space-md px-space-md align-top">
                                        <div class="flex items-center gap-space-sm">
                                            <div class="w-20 rounded-lg overflow-hidden shrink-0">
                                                <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" iconSize="text-[24px]" />
                                            </div>
                                            <div class="min-w-0">
                                                <span class="font-label-sm text-label-sm text-secondary uppercase block">{{ $vehicle?->category?->name ?? 'Kendaraan' }}</span>
                                                <span class="font-title-sm text-title-sm font-bold text-on-surface block {{ $rental->status === 'cancelled' ? 'line-through' : '' }}">
                                                    {{ $vehicle?->brand }} {{ $vehicle?->model }}
                                                </span>
                                                <span class="font-mono text-[11px] text-on-surface-variant">{{ $vehicle?->plate_number }}</span>
                                            </div>
                                        </div>
                                        @if($returnRecord)
                                            <div class="mt-2 p-2 rounded-lg bg-surface-container-low text-[12px] flex flex-wrap items-center gap-x-4 gap-y-1">
                                                <span>Kembali: <strong>{{ $returnRecord->returned_at->format('d M Y H:i') }}</strong></span>
                                                <span>Telat: <strong>{{ $returnRecord->late_days }} hr</strong></span>
                                                <span class="{{ $returnRecord->total_penalty > 0 ? 'text-error font-semibold' : 'text-[#065F46] font-semibold' }}">
                                                    Denda: Rp {{ number_format($returnRecord->total_penalty, 0, ',', '.') }}
                                                </span>
                                                <span class="text-[#059669] font-semibold">
                                                    Refund Deposit: Rp {{ number_format($returnRecord->deposit_refunded, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-space-md px-space-md align-top">
                                        <div class="font-medium whitespace-nowrap">{{ $rental->start_date->format('d M Y') }} — {{ $rental->end_date->format('d M Y') }}</div>
                                        <div class="text-[12px] text-on-surface-variant">{{ $rental->total_days }} Hari • {{ $rental->pickup_location }}</div>
                                    </td>
                                    <td class="py-space-md px-space-md align-top whitespace-nowrap">
                                        <div class="font-title-sm text-title-sm font-bold text-secondary">
                                            Rp {{ number_format($rental->total_amount, 0, ',', '.') }}
                                        </div>
                                        <div class="font-label-sm text-label-sm {{ $latestPayment?->status === 'paid' ? 'text-[#059669]' : 'text-on-surface-variant' }}">
                                            @if($latestPayment)
                                                {{ $latestPayment->status === 'paid' ? 'Lunas' : ucfirst($latestPayment->status) }}
                                                ({{ strtoupper(str_replace('_', ' ', $latestPayment->payment_method)) }})
                                            @else
                                                Belum dibayar
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md align-top">
                                        <x-status-badge :status="$badgeStatus" :label="$badgeLabel" />
                                    </td>
                                    <td class="py-space-md px-space-md align-top text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-space-xs">
                                            @if($rental->status === 'pending')
                                                <a href="{{ route('customer.payment.show', $rental) }}"
                                                   class="px-space-sm py-1.5 bg-secondary text-on-secondary hover:bg-secondary-container rounded-lg font-label-sm text-label-sm font-semibold inline-flex items-center gap-1 shadow-sm">
                                                    <span class="material-symbols-outlined text-[16px]">payment</span>
                                                    <span>Bayar</span>
                                                </a>
                                                <form method="POST" action="{{ route('customer.rentals.cancel', $rental) }}"
                                                      onsubmit="return confirm('Batalkan pesanan #{{ $rental->booking_code }}?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="px-space-sm py-1.5 bg-surface-container-low hover:bg-error-container hover:text-on-error-container text-on-surface-variant rounded-lg font-label-sm text-label-sm font-semibold transition-colors">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @elseif(in_array($rental->status, ['confirmed', 'ongoing'], true))
                                                <a href="{{ route('customer.payment.show', $rental) }}"
                                                   class="px-space-sm py-1.5 bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary hover:text-on-secondary rounded-lg font-label-sm text-label-sm font-semibold inline-flex items-center gap-1 transition-colors">
                                                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                                    <span>Detail</span>
                                                </a>
                                            @elseif($vehicle)
                                                <a href="{{ route('customer.vehicles.show', $vehicle) }}"
                                                   class="px-space-sm py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg font-label-sm text-label-sm font-semibold inline-flex items-center gap-1 transition-colors">
                                                    <span class="material-symbols-outlined text-[16px]">replay</span>
                                                    <span>Sewa Lagi</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm text-center flex flex-col items-center gap-space-sm">
                <span class="material-symbols-outlined text-[56px] text-on-surface-variant/40">receipt_long</span>
                <h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">Belum Ada Riwayat Rental</h4>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
                    Anda belum memiliki transaksi penyewaan kendaraan. Jelajahi katalog kami dan pilih armada terbaik untuk perjalanan Anda.
                </p>
                <a href="{{ route('customer.catalog') }}"
                   class="mt-space-xs px-space-lg py-space-sm bg-secondary text-on-secondary rounded-lg font-title-sm text-title-sm shadow-sm hover:bg-secondary-container transition-colors">
                    Jelajahi Katalog Kendaraan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        let activeFilter = 'all';
        const tabButtons = document.querySelectorAll('.tab-btn');
        const orderRows = document.querySelectorAll('.order-card');
        const searchInput = document.getElementById('history-search');

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            orderRows.forEach((row) => {
                const status = row.getAttribute('data-status');
                const searchText = row.getAttribute('data-search') || '';
                const matchStatus = activeFilter === 'all' || status === activeFilter;
                const matchSearch = !q || searchText.includes(q);
                row.style.display = (matchStatus && matchSearch) ? '' : 'none';
            });
        }

        tabButtons.forEach((button) => {
            button.addEventListener('click', () => {
                tabButtons.forEach((btn) => {
                    btn.classList.remove('bg-secondary', 'text-on-secondary');
                    btn.classList.add('text-on-surface-variant');
                });
                button.classList.add('bg-secondary', 'text-on-secondary');
                button.classList.remove('text-on-surface-variant');

                activeFilter = button.getAttribute('data-filter');
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);
    })();
</script>
@endpush
