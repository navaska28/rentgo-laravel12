@extends('layouts.admin')

@section('title', 'Kelola Armada Kendaraan')
@section('header-title', 'Manajemen Armada Kendaraan')

@section('content')
<div class="flex flex-col w-full space-y-space-lg">
    <!-- Top Header & Primary CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pt-space-sm">
        <div>
            <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Inventaris Armada</span>
            <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">Daftar Kendaraan RentGo</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                Kelola unit armada, kategori, tarif harian, foto kendaraan, dan status ketersediaan operasional.
            </p>
        </div>

        <a href="{{ route('admin.vehicles.create') }}"
           class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl bg-secondary hover:bg-secondary-container text-on-secondary font-label-md text-label-md font-bold shadow-md transition-all shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Tambah Kendaraan</span>
        </a>
    </div>

    <!-- Quick Fleet Status Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-sm">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Total Armada</span>
                <span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $vehicles->count() }}</span>
            </div>
            <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary shrink-0">
                <span class="material-symbols-outlined text-[22px]">directions_car</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-sm">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Tersedia</span>
                <span class="font-headline-md text-headline-md text-[#059669] font-bold">{{ $vehicles->where('status', 'available')->count() }}</span>
            </div>
            <x-status-badge status="available" />
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-sm">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Disewa</span>
                <span class="font-headline-md text-headline-md text-secondary font-bold">{{ $vehicles->where('status', 'rented')->count() }}</span>
            </div>
            <x-status-badge status="rented" />
        </div>
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-sm">
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Maintenance</span>
                <span class="font-headline-md text-headline-md text-error font-bold">{{ $vehicles->where('status', 'maintenance')->count() }}</span>
            </div>
            <x-status-badge status="maintenance" />
        </div>
    </div>

    <!-- Responsive Fleet Table -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md md:p-space-lg">
        <div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
            <table class="w-full min-w-[820px] text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-space-md px-space-md">Unit &amp; Foto</th>
                        <th class="py-space-md px-space-md">Kategori</th>
                        <th class="py-space-md px-space-md">Plat Nomor</th>
                        <th class="py-space-md px-space-md">Tarif Harian</th>
                        <th class="py-space-md px-space-md">Status</th>
                        <th class="py-space-md px-space-md text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20 font-body-sm text-body-sm text-on-surface">
                    @forelse($vehicles as $vehicle)
                        <tr class="hover:bg-surface-container-lowest/80 transition-colors">
                            <td class="py-space-md px-space-md">
                                <div class="flex items-center gap-space-md">
                                    <div class="w-24 rounded-lg overflow-hidden shrink-0 shadow-sm">
                                        <x-vehicle-image :vehicle="$vehicle" aspect="aspect-video" iconSize="text-[24px]" />
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-title-sm text-title-sm text-on-surface font-bold">
                                            {{ $vehicle->brand }} {{ $vehicle->model }}
                                        </div>
                                        <div class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">
                                            {{ $vehicle->year }} • {{ ucfirst($vehicle->transmission) }} • {{ $vehicle->seat_capacity }} Kursi
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-space-md px-space-md whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                                    {{ $vehicle->category?->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td class="py-space-md px-space-md font-mono font-semibold whitespace-nowrap">
                                {{ $vehicle->plate_number }}
                            </td>
                            <td class="py-space-md px-space-md font-title-sm text-title-sm font-bold whitespace-nowrap">
                                Rp {{ number_format($vehicle->daily_rate, 0, ',', '.') }}
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">/hari</span>
                            </td>
                            <td class="py-space-md px-space-md">
                                <x-status-badge :status="$vehicle->status" />
                            </td>
                            <td class="py-space-md px-space-md text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-space-xs">
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                       class="px-space-sm py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold inline-flex items-center gap-1 transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                        <span>Edit</span>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.vehicles.destroy', $vehicle) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?');"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-space-sm py-1.5 rounded-lg bg-error-container/70 hover:bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold inline-flex items-center gap-1 transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-space-xl px-space-md text-center">
                                <div class="flex flex-col items-center justify-center gap-space-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[48px] text-secondary/50">directions_car</span>
                                    <p class="font-title-sm text-title-sm text-on-surface font-semibold">Belum ada unit kendaraan terdaftar</p>
                                    <a href="{{ route('admin.vehicles.create') }}"
                                       class="px-space-md py-space-sm rounded-lg bg-secondary text-on-secondary font-label-md font-semibold">
                                        + Tambah Kendaraan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
