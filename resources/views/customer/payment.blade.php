@extends('layouts.customer')

@section('title', 'Pembayaran — #' . $rental->booking_code)

@section('content')
@php
    $vehicle = $rental->vehicle;
    $isPaid = $payment && $payment->status === 'paid';
    $badgeStatus = $isPaid ? 'paid' : ($rental->status === 'confirmed' ? 'booked' : $rental->status);
    $badgeLabel = $isPaid ? 'Lunas • Terverifikasi Admin' : ($rental->status === 'confirmed' ? 'Menunggu Verifikasi Admin' : null);
@endphp

<div class="flex flex-col w-full">
    <div class="max-w-7xl mx-auto w-full px-margin-mobile md:px-margin py-space-lg">
        <!-- Top Stepper Process Banner -->
        <div class="w-full bg-surface-container-low rounded-xl p-space-md mb-space-lg shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
                <div class="flex items-center gap-space-md">
                    <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold shrink-0">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-space-xs text-secondary font-label-sm">
                            <span class="material-symbols-outlined text-[16px]">verified</span>
                            <span>CHECKOUT PEMBAYARAN AMAN</span>
                        </div>
                        <h1 class="font-headline-sm text-headline-sm text-on-surface">Penyelesaian Reservasi Kendaraan</h1>
                    </div>
                </div>

                <div class="flex items-center gap-space-xs text-label-sm font-label-sm overflow-x-auto pb-space-xs md:pb-0">
                    <div class="flex items-center gap-space-xs opacity-60 shrink-0">
                        <span class="w-5 h-5 rounded-full bg-surface-container-highest flex items-center justify-center text-[10px]">1</span>
                        <span class="hidden sm:inline">Detail</span>
                    </div>
                    <span class="text-outline-variant">/</span>
                    <div class="flex items-center gap-space-xs opacity-60 shrink-0">
                        <span class="w-5 h-5 rounded-full bg-surface-container-highest flex items-center justify-center text-[10px]">2</span>
                        <span class="hidden sm:inline">Booking</span>
                    </div>
                    <span class="text-outline-variant">/</span>
                    <div class="flex items-center gap-space-xs shrink-0 {{ $isPaid ? 'text-on-tertiary-container' : 'text-secondary font-bold' }}">
                        <span class="w-5 h-5 rounded-full {{ $isPaid ? 'bg-tertiary-fixed text-on-tertiary-fixed' : 'bg-secondary text-on-secondary' }} flex items-center justify-center text-[10px]">3</span>
                        <span>Pembayaran</span>
                    </div>
                    <span class="text-outline-variant">/</span>
                    <div class="flex items-center gap-space-xs shrink-0 {{ $isPaid ? 'text-secondary font-bold' : 'text-on-surface-variant opacity-40' }}">
                        <span class="w-5 h-5 rounded-full {{ $isPaid ? 'bg-secondary text-on-secondary' : 'bg-surface-container-highest' }} flex items-center justify-center text-[10px]">4</span>
                        <span class="hidden sm:inline">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Status Bar -->
        <div class="w-full bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm mb-space-lg flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
            <div class="flex flex-wrap items-center gap-space-md">
                <div class="space-y-space-xs">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nomor Referensi Booking</span>
                    <div class="flex items-center gap-space-xs">
                        <span class="font-title-md sm:font-headline-sm text-title-md sm:text-headline-sm text-on-surface font-bold tracking-tight break-all">#{{ $rental->booking_code }}</span>
                        <button type="button" id="copy-booking-btn" title="Salin Kode Booking"
                                class="p-space-xs text-secondary hover:bg-surface-container-high rounded-lg transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[18px]">content_copy</span>
                        </button>
                    </div>
                </div>

                <div class="hidden sm:block h-10 w-px bg-surface-container-highest mx-space-xs"></div>

                <x-status-badge :status="$badgeStatus" :label="$badgeLabel" />
            </div>

            @if(!$isPaid && $rental->status === 'pending')
                <div class="flex items-center gap-space-md bg-surface-container-low px-space-md py-space-sm rounded-xl">
                    <span class="material-symbols-outlined text-secondary text-[24px]">timer</span>
                    <div>
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Selesaikan Pembayaran Dalam:</span>
                        <span class="font-title-md text-title-md text-secondary font-bold tracking-wider" id="countdown-timer">00:59:59</span>
                    </div>
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('customer.payment.confirm', $rental) }}" enctype="multipart/form-data"
              class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
            @csrf

            <!-- LEFT COLUMN: Payment Channels & Proof -->
            <div class="lg:col-span-7 space-y-space-lg min-w-0">
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm space-y-space-md">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-title-md text-title-md text-on-surface">Pilih Metode Pembayaran</h2>
                        <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-[16px] text-on-tertiary-container">verified_user</span> Transaksi Terenkripsi
                        </span>
                    </div>

                    <input type="hidden" name="payment_method" id="payment_method_input"
                           value="{{ old('payment_method', $payment?->payment_method ?? 'virtual_account') }}" />
                    @error('payment_method')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-space-xs p-space-xs bg-surface-container-low rounded-lg">
                        <button type="button" data-method="virtual_account" data-panel="panel-va"
                                class="pay-tab-btn px-space-sm py-space-sm rounded-lg font-label-md text-label-md flex flex-col items-center gap-space-xs text-center transition-all bg-secondary-container text-on-secondary-container font-semibold shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">account_balance</span>
                            <span>Virtual Account</span>
                        </button>
                        <button type="button" data-method="qris" data-panel="panel-qris"
                                class="pay-tab-btn px-space-sm py-space-sm rounded-lg font-label-md text-label-md flex flex-col items-center gap-space-xs text-center transition-all text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                            <span>QRIS</span>
                        </button>
                        <button type="button" data-method="credit_card" data-panel="panel-cc"
                                class="pay-tab-btn px-space-sm py-space-sm rounded-lg font-label-md text-label-md flex flex-col items-center gap-space-xs text-center transition-all text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-[20px]">credit_card</span>
                            <span>Kartu Kredit</span>
                        </button>
                        <button type="button" data-method="bank_transfer" data-panel="panel-manual"
                                class="pay-tab-btn px-space-sm py-space-sm rounded-lg font-label-md text-label-md flex flex-col items-center gap-space-xs text-center transition-all text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                            <span>Transfer Bank</span>
                        </button>
                    </div>

                    <!-- Panel VA -->
                    <div id="panel-va" class="payment-panel bg-surface-container-low rounded-xl p-space-md md:p-space-lg space-y-space-md">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-title-sm text-title-sm text-on-surface">Virtual Account RentGo (BCA / Mandiri / BRI / BNI)</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">PT RentGo Solusi Nusantara</p>
                            </div>
                            <span class="text-[#065F46] bg-[#ECFDF5] px-space-sm py-space-xs rounded-full font-label-sm text-label-sm">Otomatis Dicek</span>
                        </div>
                        <div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm shadow-sm">
                            <div class="min-w-0">
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Nomor Virtual Account</span>
                                <div class="font-title-md sm:font-headline-sm text-title-md sm:text-headline-sm text-on-surface font-bold tracking-wider font-mono break-all" id="va-number-text">
                                    8277 {{ str_pad((string) $rental->id, 4, '0', STR_PAD_LEFT) }} {{ now()->format('md') }} 8890
                                </div>
                            </div>
                            <button type="button" id="copy-va-btn"
                                    class="px-space-md py-space-sm bg-secondary text-on-secondary rounded-lg font-label-md text-label-md flex items-center justify-center gap-space-xs hover:opacity-90 shrink-0">
                                <span class="material-symbols-outlined text-[18px]">content_copy</span>
                                <span>Salin VA</span>
                            </button>
                        </div>
                        <div class="bg-surface-container-lowest rounded-lg p-space-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm shadow-sm">
                            <div>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Total Tagihan</span>
                                <div class="font-headline-sm text-headline-sm text-secondary font-bold">
                                    Rp {{ number_format($rental->total_amount, 0, ',', '.') }}
                                </div>
                            </div>
                            <button type="button" id="copy-amount-btn"
                                    class="px-space-md py-space-sm bg-surface-container-high text-on-surface rounded-lg font-label-md text-label-md flex items-center justify-center gap-space-xs hover:bg-surface-container-highest shrink-0">
                                <span class="material-symbols-outlined text-[18px]">copy_all</span>
                                <span>Salin Nominal</span>
                            </button>
                        </div>
                    </div>

                    <!-- Panel QRIS -->
                    <div id="panel-qris" class="payment-panel hidden bg-surface-container-low rounded-xl p-space-lg text-center space-y-space-sm">
                        <span class="font-title-sm text-title-sm text-on-surface block">Scan QRIS RentGo Nasional</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Mendukung GoPay, OVO, DANA, ShopeePay, dan seluruh Mobile Banking.</p>
                        <div class="inline-flex p-4 bg-surface-container-lowest rounded-xl shadow-sm">
                            <span class="material-symbols-outlined text-[120px] text-on-surface">qr_code_2</span>
                        </div>
                        <p class="font-title-md text-title-md text-secondary font-bold">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</p>
                    </div>

                    <!-- Panel Credit Card -->
                    <div id="panel-cc" class="payment-panel hidden bg-surface-container-low rounded-xl p-space-lg space-y-space-sm">
                        <h3 class="font-title-sm text-title-sm text-on-surface">Pembayaran Kartu Kredit / Debit Online</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Mendukung Visa, Mastercard, dan JCB dengan proteksi 3D Secure. Klik konfirmasi pembayaran untuk melanjutkan verifikasi admin.
                        </p>
                    </div>

                    <!-- Panel Bank Transfer -->
                    <div id="panel-manual" class="payment-panel hidden bg-surface-container-low rounded-xl p-space-lg space-y-space-sm">
                        <h3 class="font-title-sm text-title-sm text-on-surface">Transfer Manual Rekening BCA</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">No. Rekening: <strong class="font-mono text-on-surface">5210-8891-4400</strong> a.n. <strong>PT RentGo Solusi Nusantara</strong></p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Mohon unggah bukti transfer di bawah ini sebelum menekan tombol konfirmasi.</p>
                    </div>

                    <!-- Upload Proof -->
                    @if(!$isPaid && $rental->status === 'pending')
                        <div class="bg-surface-container-low rounded-xl p-space-md space-y-space-md">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                    <label for="proof-upload" class="font-title-sm text-title-sm text-on-surface">Unggah Bukti Pembayaran (Opsional)</label>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant">JPG, PNG, PDF maks. 5MB</span>
                                </div>
                                <input type="file" name="proof" id="proof-upload" accept="image/*,.pdf"
                                       class="block w-full text-body-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:font-label-md file:bg-secondary file:text-on-secondary hover:file:bg-secondary-container cursor-pointer focus:outline-none focus:ring-2 focus:ring-secondary rounded-lg" />
                                @error('proof')
                                    <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="pay-notes" class="block font-label-md text-label-md text-on-surface mb-1">Catatan Pembayaran (Opsional)</label>
                                <input id="pay-notes" name="notes" type="text" value="{{ old('notes') }}" placeholder="Contoh: Transfer dari rekening BCA a.n. Budi"
                                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-secondary" />
                                @error('notes')
                                    <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT COLUMN: Order Summary (5 Cols) -->
            <div class="lg:col-span-5 space-y-space-lg min-w-0">
                <div class="bg-surface-container-lowest rounded-xl p-space-md md:p-space-lg shadow-sm space-y-space-md">
                    <div class="flex items-center justify-between pb-space-xs">
                        <h2 class="font-title-md text-title-md text-on-surface">Ringkasan Rental</h2>
                        <span class="font-label-sm text-label-sm bg-surface-container-high text-on-surface px-space-sm py-space-xs rounded-full">
                            {{ $rental->total_days }} Hari
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-space-md bg-surface-container-low rounded-xl p-space-md items-start sm:items-center">
                        <div class="w-full sm:w-28 rounded-lg overflow-hidden shrink-0">
                            <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" iconSize="text-[32px]" />
                        </div>
                        <div class="space-y-space-xs min-w-0">
                            <div class="flex flex-wrap items-center gap-space-xs">
                                <span class="font-label-sm text-label-sm px-1.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-semibold">
                                    {{ ucfirst($vehicle?->transmission ?? 'matic') }}
                                </span>
                                <span class="font-label-sm text-label-sm px-1.5 py-0.5 rounded bg-surface-container-highest text-on-surface-variant">
                                    {{ ucfirst($vehicle?->fuel_type ?? 'bensin') }}
                                </span>
                            </div>
                            <h3 class="font-title-sm text-title-sm text-on-surface font-bold">{{ $vehicle?->brand }} {{ $vehicle?->model }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                {{ $vehicle?->year }} • {{ $rental->with_driver ? 'Dengan Supir' : 'Lepas Kunci' }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-space-sm">
                        <div class="flex items-start gap-space-sm">
                            <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5 shrink-0">calendar_month</span>
                            <div class="text-body-sm">
                                <span class="text-on-surface-variant block font-label-sm text-label-sm">Jadwal Penggunaan ({{ $rental->total_days }} Hari)</span>
                                <span class="text-on-surface font-semibold">
                                    {{ $rental->start_date->format('d M Y, H:i') }} — {{ $rental->end_date->format('d M Y, H:i') }} WIB
                                </span>
                            </div>
                        </div>
                        <div class="flex items-start gap-space-sm">
                            <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5 shrink-0">location_on</span>
                            <div class="text-body-sm">
                                <span class="text-on-surface-variant block font-label-sm text-label-sm">Lokasi Serah Terima</span>
                                <span class="text-on-surface font-semibold">{{ $rental->pickup_location }}</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-space-sm">
                            <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5 shrink-0">person</span>
                            <div class="text-body-sm">
                                <span class="text-on-surface-variant block font-label-sm text-label-sm">Penyewa Terdaftar</span>
                                <span class="text-on-surface font-semibold">
                                    {{ $rental->user->name }} {{ $rental->user->phone ? '(' . $rental->user->phone . ')' : '' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-space-sm pt-space-sm border-t border-surface-container">
                        <h4 class="font-title-sm text-title-sm text-on-surface">Rincian Pembayaran</h4>
                        <div class="flex justify-between font-body-sm text-body-sm">
                            <span class="text-on-surface-variant">Sewa Unit ({{ $rental->total_days }} Hari)</span>
                            <span class="text-on-surface font-semibold">Rp {{ number_format($rental->base_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($rental->driver_fee > 0)
                            <div class="flex justify-between font-body-sm text-body-sm">
                                <span class="text-on-surface-variant">Layanan Supir</span>
                                <span class="text-on-surface font-semibold">Rp {{ number_format($rental->driver_fee, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($rental->insurance_fee > 0)
                            <div class="flex justify-between font-body-sm text-body-sm">
                                <span class="text-on-surface-variant">Proteksi Asuransi Ekstra</span>
                                <span class="text-on-surface font-semibold">Rp {{ number_format($rental->insurance_fee, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between font-body-sm text-body-sm">
                            <span class="text-on-surface-variant">Deposit Jaminan (Refundable)</span>
                            <span class="text-on-surface font-semibold">Rp {{ number_format($rental->deposit_amount, 0, ',', '.') }}</span>
                        </div>

                        <div class="pt-space-sm flex justify-between items-baseline gap-2">
                            <div>
                                <span class="font-title-md text-title-md text-on-surface block font-bold">Total Pembayaran</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">Kode Bayar: {{ $payment?->payment_code ?? '-' }}</span>
                            </div>
                            <span class="font-headline-md text-headline-md text-secondary font-bold shrink-0">
                                Rp {{ number_format($rental->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-space-sm pt-space-xs">
                        @if(!$isPaid && $rental->status === 'pending')
                            <button type="submit"
                                    class="w-full py-space-md bg-secondary text-on-secondary rounded-xl font-title-sm text-title-sm font-semibold flex items-center justify-center gap-space-sm shadow-md hover:bg-secondary/90 transition-all">
                                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                <span>Konfirmasi Pembayaran Sekarang</span>
                            </button>
                        @endif

                        <a href="{{ route('customer.history') }}"
                           class="w-full py-space-sm bg-surface-container-high text-on-surface rounded-xl font-label-md text-label-md font-semibold flex items-center justify-center gap-space-sm hover:bg-surface-container-highest transition-colors">
                            <span class="material-symbols-outlined text-[18px]">history</span>
                            <span>Lihat Riwayat Rental</span>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-space-sm bg-inverse-surface text-inverse-on-surface px-space-md py-space-sm rounded-xl shadow-xl font-label-md text-label-md" id="toast">
    <span class="material-symbols-outlined text-secondary-fixed text-[20px]">check_circle</span>
    <span id="toast-message">Tersalin!</span>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const toast = document.getElementById('toast');
        const toastMsg = document.getElementById('toast-message');
        let toastTimeout;

        function showToast(text) {
            toastMsg.textContent = text;
            toast.classList.remove('translate-y-20', 'opacity-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 2500);
        }

        const methodInput = document.getElementById('payment_method_input');
        document.querySelectorAll('.pay-tab-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.pay-tab-btn').forEach((b) => {
                    b.className = 'pay-tab-btn px-space-sm py-space-sm rounded-lg font-label-md text-label-md flex flex-col items-center gap-space-xs text-center transition-all text-on-surface-variant hover:text-on-surface';
                });
                btn.className = 'pay-tab-btn px-space-sm py-space-sm rounded-lg font-label-md text-label-md flex flex-col items-center gap-space-xs text-center transition-all bg-secondary-container text-on-secondary-container font-semibold shadow-sm';

                document.querySelectorAll('.payment-panel').forEach((p) => p.classList.add('hidden'));
                document.getElementById(btn.dataset.panel)?.classList.remove('hidden');
                if (methodInput) {
                    methodInput.value = btn.dataset.method;
                }
            });
        });

        document.getElementById('copy-booking-btn')?.addEventListener('click', () => {
            navigator.clipboard?.writeText('{{ $rental->booking_code }}');
            showToast('Kode booking #{{ $rental->booking_code }} tersalin!');
        });

        document.getElementById('copy-va-btn')?.addEventListener('click', () => {
            const va = document.getElementById('va-number-text')?.textContent.trim();
            navigator.clipboard?.writeText(va);
            showToast('Nomor Virtual Account tersalin!');
        });

        document.getElementById('copy-amount-btn')?.addEventListener('click', () => {
            navigator.clipboard?.writeText('{{ (int) $rental->total_amount }}');
            showToast('Total nominal tagihan tersalin!');
        });

        const countdownElement = document.getElementById('countdown-timer');
        if (countdownElement) {
            let totalSeconds = 59 * 60 + 59;
            setInterval(() => {
                if (totalSeconds <= 0) {
                    countdownElement.textContent = '00:00:00';
                    return;
                }
                totalSeconds--;
                const h = Math.floor(totalSeconds / 3600);
                const m = Math.floor((totalSeconds % 3600) / 60);
                const s = totalSeconds % 60;
                countdownElement.textContent =
                    String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }, 1000);
        }
    })();
</script>
@endpush
