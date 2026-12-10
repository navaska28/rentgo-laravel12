@props([
    'status' => 'available',
    'label' => null,
])

@php
    $normalized = strtolower((string) $status);

    $config = match ($normalized) {
        'available', 'tersedia' => [
            'text' => $label ?? 'Tersedia',
            'bg' => 'bg-[#ECFDF5] text-[#065F46] ring-1 ring-[#A7F3D0]',
            'dot' => 'bg-[#10B981]',
        ],
        'completed', 'selesai', 'paid', 'lunas' => [
            'text' => $label ?? ($normalized === 'paid' || $normalized === 'lunas' ? 'Lunas' : 'Selesai'),
            'bg' => 'bg-[#ECFDF5] text-[#065F46] ring-1 ring-[#A7F3D0]',
            'dot' => 'bg-[#059669]',
        ],
        'rented', 'disewa', 'ongoing' => [
            'text' => $label ?? ($normalized === 'ongoing' ? 'Ongoing (Disewa)' : 'Disewa'),
            'bg' => 'bg-[#EFF6FF] text-[#1E40AF] ring-1 ring-[#BFDBFE]',
            'dot' => 'bg-[#2563EB]',
        ],
        'booked', 'confirmed' => [
            'text' => $label ?? 'Terjadwal / Verifikasi',
            'bg' => 'bg-[#EFF6FF] text-[#1E40AF] ring-1 ring-[#BFDBFE]',
            'dot' => 'bg-[#316bf3]',
        ],
        'maintenance', 'servis' => [
            'text' => $label ?? 'Maintenance',
            'bg' => 'bg-[#FFF1F2] text-[#9F1239] ring-1 ring-[#FECDD3]',
            'dot' => 'bg-[#E11D48]',
        ],
        'pending', 'pending_payment', 'menunggu' => [
            'text' => $label ?? 'Menunggu Pembayaran',
            'bg' => 'bg-[#FFFBEB] text-[#92400E] ring-1 ring-[#FDE68A]',
            'dot' => 'bg-[#F59E0B]',
        ],
        'cancelled', 'dibatalkan', 'failed' => [
            'text' => $label ?? ($normalized === 'failed' ? 'Gagal' : 'Dibatalkan'),
            'bg' => 'bg-[#F1F5F9] text-[#475569] ring-1 ring-[#E2E8F0]',
            'dot' => 'bg-[#94A3B8]',
        ],
        default => [
            'text' => $label ?? ucfirst(str_replace('_', ' ', $normalized)),
            'bg' => 'bg-surface-container-high text-on-surface-variant',
            'dot' => 'bg-outline',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm font-semibold whitespace-nowrap ' . $config['bg']]) }}>
    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $config['dot'] }}"></span>
    <span>{{ $config['text'] }}</span>
</span>
