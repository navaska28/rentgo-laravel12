@extends('layouts.customer')

@section('title', 'Form Booking — ' . $vehicle->brand . ' ' . $vehicle->model)

@section('content')
@php
    $defaultStart = request('start_date', old('start_date', now()->format('Y-m-d')));
    $defaultEnd = request('end_date', old('end_date', now()->addDays(2)->format('Y-m-d')));
    $defaultDriver = old('with_driver', request('with_driver', '0')) == '1';
    $defaultInsurance = old('extra_insurance', request('extra_insurance', '1')) == '1';
@endphp

<div class="flex flex-col w-full">
    <!-- Stepper Banner -->
    <section class="w-full bg-surface-container-low/70 py-space-lg">
        <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin flex flex-col gap-space-lg">
            <div class="flex flex-wrap items-center justify-between gap-space-md">
                <a class="inline-flex items-center gap-space-sm px-space-md py-space-sm rounded-full bg-surface-container-lowest text-on-surface shadow-sm hover:shadow-md transition-all font-label-md text-label-md"
                   href="{{ route('customer.vehicles.show', $vehicle) }}">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali ke Detail Kendaraan</span>
                </a>
                <div class="flex items-center gap-space-sm font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px] text-secondary">lock</span>
                    <span>Reservasi Terenkripsi • {{ $vehicle->plate_number }}</span>
                </div>
            </div>

            <div class="w-full bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-9 h-9 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">check</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-label-sm text-label-sm text-on-tertiary-fixed-variant uppercase">Langkah 1</p>
                            <p class="font-title-sm text-title-sm text-on-surface truncate">Detail Kendaraan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm">
                        <div class="w-9 h-9 rounded-full bg-secondary text-on-secondary flex items-center justify-center shrink-0 shadow-md">
                            <span class="font-title-sm text-title-sm">2</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-label-sm text-label-sm text-secondary uppercase">Langkah 2 • Aktif</p>
                            <p class="font-title-sm text-title-sm text-on-surface truncate">Booking Rental</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm opacity-60">
                        <div class="w-9 h-9 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center shrink-0">
                            <span class="font-title-sm text-title-sm">3</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Langkah 3</p>
                            <p class="font-title-sm text-title-sm text-on-surface-variant truncate">Pembayaran</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm opacity-60">
                        <div class="w-9 h-9 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center shrink-0">
                            <span class="font-title-sm text-title-sm">4</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Langkah 4</p>
                            <p class="font-title-sm text-title-sm text-on-surface-variant truncate">Selesai</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form Workspace -->
    <section class="w-full max-w-7xl mx-auto px-margin-mobile md:px-margin py-space-xl">
        <form method="POST" action="{{ route('customer.booking.store', $vehicle) }}" class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
            @csrf

            <!-- LEFT COLUMN (7 Cols) -->
            <div class="lg:col-span-7 flex flex-col gap-space-lg min-w-0">
                <!-- Selected Vehicle Card -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col sm:flex-row gap-space-md items-center">
                    <div class="w-full sm:w-44 rounded-lg overflow-hidden shrink-0">
                        <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" iconSize="text-[44px]" />
                    </div>
                    <div class="flex-1 min-w-0 w-full flex flex-col gap-space-sm">
                        <div class="flex flex-wrap items-center justify-between gap-space-xs">
                            <span class="inline-flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
                                {{ $vehicle->category?->name ?? 'Armada' }}
                            </span>
                            <x-status-badge :status="$vehicle->status" />
                        </div>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface truncate">{{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})</h2>
                        <div class="flex flex-wrap items-center gap-space-md font-body-sm text-body-sm text-on-surface-variant">
                            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">airline_seat_recline_normal</span> {{ $vehicle->seat_capacity }} Kursi</span>
                            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">settings</span> {{ ucfirst($vehicle->transmission) }}</span>
                            <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">local_gas_station</span> {{ ucfirst($vehicle->fuel_type) }}</span>
                        </div>
                        <div class="flex items-baseline gap-space-xs">
                            <span class="font-headline-sm text-headline-sm text-secondary">Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">/ hari</span>
                        </div>
                    </div>
                </div>

                <!-- 01 / Jadwal Penyewaan -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col gap-space-lg">
                    <div class="flex flex-wrap items-center justify-between gap-space-sm">
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">01 / Jadwal Penyewaan</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Tentukan Tanggal &amp; Waktu</h3>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-space-md py-space-xs rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md transition-all" id="validation-badge">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            <span id="validation-badge-text">Jadwal valid</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        <div class="flex flex-col gap-space-xs">
                            <label class="font-label-md text-label-md text-on-surface" for="start-date">Tanggal Mulai Penyewaan</label>
                            <input id="start-date" name="start_date" type="date" min="{{ now()->format('Y-m-d') }}" value="{{ $defaultStart }}" required
                                   class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all" />
                            @error('start_date')
                                <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                            @else
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Minimal pemesanan hari ini</span>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-space-xs">
                            <label class="font-label-md text-label-md text-on-surface" for="end-date">Tanggal Pengembalian</label>
                            <input id="end-date" name="end_date" type="date" min="{{ now()->addDay()->format('Y-m-d') }}" value="{{ $defaultEnd }}" required
                                   class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all" />
                            @error('end_date')
                                <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                            @else
                                <p class="flex items-center gap-1 font-body-sm text-body-sm text-on-tertiary-fixed-variant" id="date-helper">
                                    <span class="material-symbols-outlined text-[15px]">info</span>
                                    <span>Tanggal kembali harus setelah tanggal mulai</span>
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-space-sm">
                        <label class="font-label-md text-label-md text-on-surface">Waktu Pengambilan Kendaraan</label>
                        <input type="hidden" name="pickup_time" id="pickup-time-input" value="{{ old('pickup_time', '09:00') }}" />
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-space-sm" id="time-selector">
                            @foreach(['08:00', '09:00', '10:00', '13:00', '15:00', '17:00'] as $timeSlot)
                                @php $isSelectedTime = old('pickup_time', '09:00') === $timeSlot; @endphp
                                <button type="button" data-time="{{ $timeSlot }}"
                                        class="time-pill py-space-sm px-space-xs rounded-lg font-label-md text-label-md transition-all {{ $isSelectedTime ? 'bg-secondary text-on-secondary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }}">
                                    {{ $timeSlot }} WIB
                                </button>
                            @endforeach
                        </div>
                        @error('pickup_time')
                            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-surface-container rounded-xl p-space-md flex flex-wrap items-center justify-between gap-space-md">
                        <div class="flex items-center gap-space-md">
                            <div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">schedule</span>
                            </div>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Durasi Terhitung Otomatis</p>
                                <p class="font-title-md text-title-md text-on-surface" id="duration-display">Durasi Penyewaan: 2 Hari Penuh</p>
                            </div>
                        </div>
                        <span class="font-label-md text-label-md text-secondary bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm" id="pickup-summary">
                            Ambil {{ old('pickup_time', '09:00') }} WIB
                        </span>
                    </div>
                </div>

                <!-- 02 / Lokasi, Layanan & Proteksi -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col gap-space-lg">
                    <div>
                        <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">02 / Lokasi, Layanan &amp; Proteksi</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">Opsi Pengambilan &amp; Perlindungan</h3>
                    </div>

                    <input type="hidden" name="pickup_option" id="pickup-option-input" value="{{ old('pickup_option', 'pool') }}" />
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        <button type="button" data-loc="pool"
                                class="loc-option text-left p-space-md rounded-xl transition-all flex items-start gap-space-sm {{ old('pickup_option', 'pool') === 'pool' ? 'bg-secondary-fixed text-on-secondary-fixed shadow-sm' : 'bg-surface-container-low text-on-surface hover:bg-surface-container' }}">
                            <span class="material-symbols-outlined text-[22px] text-secondary mt-0.5 shrink-0">location_on</span>
                            <div>
                                <p class="font-title-sm text-title-sm">Pool Pusat RentGo Cilandak</p>
                                <p class="font-body-sm text-body-sm opacity-80">Gratis biaya serah terima • Jl. TB Simatupang No. 18</p>
                            </div>
                        </button>
                        <button type="button" data-loc="delivery"
                                class="loc-option text-left p-space-md rounded-xl transition-all flex items-start gap-space-sm {{ old('pickup_option') === 'delivery' ? 'bg-secondary-fixed text-on-secondary-fixed shadow-sm' : 'bg-surface-container-low text-on-surface hover:bg-surface-container' }}">
                            <span class="material-symbols-outlined text-[22px] text-on-surface-variant mt-0.5 shrink-0">local_shipping</span>
                            <div>
                                <p class="font-title-sm text-title-sm">Antar ke Alamat Anda</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Area Jabodetabek • Serah terima di lokasi</p>
                            </div>
                        </button>
                    </div>
                    @error('pickup_option')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror

                    <div id="delivery-address-wrap" class="{{ old('pickup_option') === 'delivery' ? '' : 'hidden' }}">
                        <label for="pickup_address" class="block font-label-md text-label-md text-on-surface mb-1">Alamat Lengkap Pengantaran</label>
                        <input id="pickup_address" name="pickup_address" type="text" value="{{ old('pickup_address') }}"
                               placeholder="Masukkan alamat lengkap / bandara / stasiun tujuan"
                               class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                        @error('pickup_address')
                            <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center justify-between gap-space-md p-space-md rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container transition-all">
                        <div class="flex items-center gap-space-md">
                            <input type="checkbox" name="with_driver" value="1" id="with-driver-checkbox" {{ $defaultDriver ? 'checked' : '' }}
                                   class="w-5 h-5 accent-secondary rounded cursor-pointer shrink-0" />
                            <div>
                                <p class="font-title-sm text-title-sm text-on-surface">Layanan Dengan Supir Profesional</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Driver berpengalaman &amp; berlisensi (12 jam/hari)</p>
                            </div>
                        </div>
                        <span class="font-title-sm text-title-sm text-secondary shrink-0">+Rp {{ number_format($driverDailyFee, 0, ',', '.') }}/hr</span>
                    </label>

                    <label class="flex items-center justify-between gap-space-md p-space-md rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container transition-all">
                        <div class="flex items-center gap-space-md">
                            <input type="checkbox" name="extra_insurance" value="1" id="extra-insurance" {{ $defaultInsurance ? 'checked' : '' }}
                                   class="w-5 h-5 accent-secondary rounded cursor-pointer shrink-0" />
                            <div>
                                <p class="font-title-sm text-title-sm text-on-surface">Proteksi Asuransi Ekstra (All-Risk)</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Bebas klaim lecet ringan, kaca pecah &amp; bantuan darurat 24/7</p>
                            </div>
                        </div>
                        <span class="font-title-sm text-title-sm text-secondary shrink-0">+Rp {{ number_format($insuranceDailyFee, 0, ',', '.') }}/hr</span>
                    </label>
                </div>

                <!-- 03 / Identitas Penyewa -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div>
                        <span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider">03 / Identitas Penyewa</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">Verifikasi SIM &amp; Kontak</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        <div>
                            <label class="block font-label-md text-label-md text-on-surface mb-1">Nama Lengkap</label>
                            <input type="text" readonly value="{{ auth()->user()->name }}"
                                   class="w-full h-11 px-space-md rounded-lg bg-surface-container text-on-surface font-body-md text-body-md border-0" />
                        </div>
                        <div>
                            <label for="phone" class="block font-label-md text-label-md text-on-surface mb-1">Nomor Telepon / WhatsApp</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}"
                                   placeholder="0812xxxxxxxx"
                                   class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                            @error('phone')
                                <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="sim_number" class="block font-label-md text-label-md text-on-surface mb-1">Nomor SIM Aktif *</label>
                        <input id="sim_number" name="sim_number" type="text" required value="{{ old('sim_number', auth()->user()->sim_number) }}"
                               placeholder="Masukkan nomor SIM A / SIM C aktif"
                               class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                        @error('sim_number')
                            <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block font-label-md text-label-md text-on-surface mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Catatan khusus permintaan unit atau pengantaran..."
                                  class="w-full p-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary resize-none">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN (5 Cols Sticky Summary) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24 flex flex-col gap-space-lg min-w-0">
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-md flex flex-col gap-space-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">Ringkasan &amp; Konfirmasi</h3>
                        <span class="font-label-sm text-label-sm px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface-variant">IDR</span>
                    </div>

                    <div class="flex flex-col gap-space-md">
                        <div class="flex items-center justify-between gap-2 font-body-md text-body-md">
                            <span class="text-on-surface-variant" id="unit-rate-label">Sewa Unit</span>
                            <span class="font-title-sm text-title-sm text-on-surface shrink-0" id="unit-rate-total">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between gap-2 font-body-md text-body-md hidden" id="driver-row">
                            <span class="text-on-surface-variant" id="driver-label">Jasa Supir</span>
                            <span class="font-title-sm text-title-sm text-on-surface shrink-0" id="driver-total">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between gap-2 font-body-md text-body-md" id="insurance-row">
                            <span class="text-on-surface-variant" id="insurance-label">Proteksi Asuransi Ekstra</span>
                            <span class="font-title-sm text-title-sm text-on-surface shrink-0" id="insurance-total">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between gap-2 font-body-md text-body-md">
                            <span class="text-on-surface-variant">Deposit Jaminan (Refundable)</span>
                            <span class="font-title-sm text-title-sm text-on-surface shrink-0">Rp {{ number_format($depositAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-low rounded-xl p-space-md flex items-center justify-between gap-2">
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Total Pembayaran</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Termasuk deposit jaminan</p>
                        </div>
                        <span class="font-headline-md text-headline-md text-secondary font-bold" id="grand-total">Rp 0</span>
                    </div>

                    <button type="submit" id="confirm-booking-btn"
                            class="w-full py-space-md px-space-lg rounded-xl bg-secondary text-on-secondary font-title-md text-title-md flex items-center justify-center gap-space-sm shadow-md hover:shadow-xl transition-all">
                        <span>Konfirmasi &amp; Lanjut Pembayaran</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </button>

                    <div class="flex flex-col gap-space-sm pt-space-xs">
                        <div class="flex items-start gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px] text-on-tertiary-container shrink-0">verified</span>
                            <span>Jaminan ketersediaan unit 100% sesuai jadwal yang dipilih.</span>
                        </div>
                        <div class="flex items-start gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px] text-on-tertiary-container shrink-0">event_available</span>
                            <span>Pembatalan gratis sebelum pembayaran dikonfirmasi.</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const startInput = document.getElementById('start-date');
        const endInput = document.getElementById('end-date');
        const validationBadge = document.getElementById('validation-badge');
        const validationBadgeText = document.getElementById('validation-badge-text');
        const dateHelper = document.getElementById('date-helper');
        const durationDisplay = document.getElementById('duration-display');
        const pickupSummary = document.getElementById('pickup-summary');
        const pickupTimeInput = document.getElementById('pickup-time-input');
        const pickupOptionInput = document.getElementById('pickup-option-input');
        const deliveryWrap = document.getElementById('delivery-address-wrap');
        const driverCheckbox = document.getElementById('with-driver-checkbox');
        const insuranceCheckbox = document.getElementById('extra-insurance');

        const unitRateLabel = document.getElementById('unit-rate-label');
        const unitRateTotal = document.getElementById('unit-rate-total');
        const driverRow = document.getElementById('driver-row');
        const driverLabel = document.getElementById('driver-label');
        const driverTotal = document.getElementById('driver-total');
        const insuranceRow = document.getElementById('insurance-row');
        const insuranceLabel = document.getElementById('insurance-label');
        const insuranceTotal = document.getElementById('insurance-total');
        const grandTotal = document.getElementById('grand-total');
        const confirmBtn = document.getElementById('confirm-booking-btn');

        const DAILY_RATE = {{ (int) $vehicle->daily_rate }};
        const DRIVER_RATE = {{ (int) $driverDailyFee }};
        const INSURANCE_RATE = {{ (int) $insuranceDailyFee }};
        const DEPOSIT = {{ (int) $depositAmount }};

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function updateCalculation() {
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);

            if (startInput.value) {
                const minEnd = new Date(start);
                minEnd.setDate(minEnd.getDate() + 1);
                endInput.min = minEnd.toISOString().split('T')[0];
            }

            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

            if (isNaN(diffDays) || diffDays <= 0) {
                validationBadge.className = 'inline-flex items-center gap-1.5 px-space-md py-space-xs rounded-full bg-error-container text-on-error-container font-label-md text-label-md transition-all';
                validationBadge.querySelector('span.material-symbols-outlined').textContent = 'error';
                validationBadgeText.textContent = 'Tanggal tidak valid';
                if (dateHelper) {
                    dateHelper.className = 'flex items-center gap-1 font-body-sm text-body-sm text-error';
                }
                durationDisplay.textContent = 'Pilih tanggal pengembalian setelah tanggal mulai';
                confirmBtn.disabled = true;
                confirmBtn.classList.add('opacity-50', 'cursor-not-allowed');
                return;
            }

            confirmBtn.disabled = false;
            confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            validationBadge.className = 'inline-flex items-center gap-1.5 px-space-md py-space-xs rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md transition-all';
            validationBadge.querySelector('span.material-symbols-outlined').textContent = 'check_circle';
            validationBadgeText.textContent = `Jadwal valid: ${diffDays} Hari`;
            if (dateHelper) {
                dateHelper.className = 'flex items-center gap-1 font-body-sm text-body-sm text-on-tertiary-fixed-variant';
            }
            durationDisplay.textContent = `Durasi Penyewaan: ${diffDays} Hari Penuh (${diffDays * 24} Jam)`;

            const unitCost = diffDays * DAILY_RATE;
            const driverCost = driverCheckbox.checked ? diffDays * DRIVER_RATE : 0;
            const insCost = insuranceCheckbox.checked ? diffDays * INSURANCE_RATE : 0;
            const total = unitCost + driverCost + insCost + DEPOSIT;

            unitRateLabel.textContent = `Sewa Unit (${diffDays} Hari x ${formatRupiah(DAILY_RATE)})`;
            unitRateTotal.textContent = formatRupiah(unitCost);

            if (driverCheckbox.checked) {
                driverRow.classList.remove('hidden');
                driverLabel.textContent = `Jasa Supir (${diffDays} Hari x ${formatRupiah(DRIVER_RATE)})`;
                driverTotal.textContent = formatRupiah(driverCost);
            } else {
                driverRow.classList.add('hidden');
            }

            if (insuranceCheckbox.checked) {
                insuranceRow.classList.remove('hidden');
                insuranceLabel.textContent = `Proteksi Asuransi Ekstra (${diffDays} Hari x ${formatRupiah(INSURANCE_RATE)})`;
                insuranceTotal.textContent = formatRupiah(insCost);
            } else {
                insuranceRow.classList.add('hidden');
            }

            grandTotal.textContent = formatRupiah(total);
        }

        startInput.addEventListener('change', updateCalculation);
        endInput.addEventListener('change', updateCalculation);
        driverCheckbox.addEventListener('change', updateCalculation);
        insuranceCheckbox.addEventListener('change', updateCalculation);

        document.querySelectorAll('.time-pill').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.time-pill').forEach((b) => {
                    b.className = 'time-pill py-space-sm px-space-xs rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-all';
                });
                btn.className = 'time-pill py-space-sm px-space-xs rounded-lg bg-secondary text-on-secondary font-label-md text-label-md shadow-sm transition-all';
                pickupTimeInput.value = btn.dataset.time;
                pickupSummary.textContent = 'Ambil ' + btn.dataset.time + ' WIB';
            });
        });

        document.querySelectorAll('.loc-option').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.loc-option').forEach((b) => {
                    b.className = 'loc-option text-left p-space-md rounded-xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all flex items-start gap-space-sm';
                });
                btn.className = 'loc-option text-left p-space-md rounded-xl bg-secondary-fixed text-on-secondary-fixed shadow-sm transition-all flex items-start gap-space-sm';
                pickupOptionInput.value = btn.dataset.loc;
                if (btn.dataset.loc === 'delivery') {
                    deliveryWrap.classList.remove('hidden');
                } else {
                    deliveryWrap.classList.add('hidden');
                }
            });
        });

        updateCalculation();
    })();
</script>
@endpush
