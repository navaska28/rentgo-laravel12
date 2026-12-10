@extends('layouts.admin')

@section('title', 'Tambah Kendaraan Baru')
@section('header-title', 'Tambah Unit Kendaraan')

@section('content')
<div class="max-w-4xl mx-auto w-full space-y-space-lg">
    <div class="flex flex-wrap items-center justify-between gap-space-sm">
        <div>
            <a href="{{ route('admin.vehicles.index') }}"
               class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary hover:underline mb-1">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali ke Daftar Armada</span>
            </a>
            <h1 class="font-headline-md text-headline-md text-on-surface font-bold">
                Tambah Kendaraan Baru
            </h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                Lengkapi informasi spesifikasi unit, tarif sewa, dan unggah foto kendaraan (opsional).
            </p>
        </div>
    </div>

    <form method="POST"
          action="{{ route('admin.vehicles.store') }}"
          enctype="multipart/form-data"
          class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md md:p-space-lg space-y-space-lg">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <div>
                <label for="vehicle_category_id" class="block font-label-md text-label-md text-on-surface mb-1">Kategori Kendaraan</label>
                <select id="vehicle_category_id" name="vehicle_category_id" required
                        class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary">
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('vehicle_category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('vehicle_category_id')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block font-label-md text-label-md text-on-surface mb-1">Status Operasional</label>
                <select id="status" name="status" required
                        class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary">
                    <option value="available" @selected(old('status', 'available') === 'available')>Tersedia (Available)</option>
                    <option value="rented" @selected(old('status') === 'rented')>Disewa (Rented)</option>
                    <option value="maintenance" @selected(old('status') === 'maintenance')>Maintenance</option>
                </select>
                @error('status')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="brand" class="block font-label-md text-label-md text-on-surface mb-1">Merek Kendaraan</label>
                <input id="brand" name="brand" type="text" required value="{{ old('brand') }}" placeholder="Contoh: Toyota"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('brand')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="model" class="block font-label-md text-label-md text-on-surface mb-1">Model / Tipe</label>
                <input id="model" name="model" type="text" required value="{{ old('model') }}" placeholder="Contoh: Avanza 1.5 G CVT"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('model')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="plate_number" class="block font-label-md text-label-md text-on-surface mb-1">Plat Nomor</label>
                <input id="plate_number" name="plate_number" type="text" required value="{{ old('plate_number') }}" placeholder="Contoh: B 1234 XYZ"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-mono font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('plate_number')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="year" class="block font-label-md text-label-md text-on-surface mb-1">Tahun Rilis</label>
                <input id="year" name="year" type="number" min="1990" max="2035" required value="{{ old('year', date('Y')) }}"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('year')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="transmission" class="block font-label-md text-label-md text-on-surface mb-1">Transmisi</label>
                <select id="transmission" name="transmission" required
                        class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary">
                    <option value="matic" @selected(old('transmission', 'matic') === 'matic')>Matic</option>
                    <option value="manual" @selected(old('transmission') === 'manual')>Manual</option>
                </select>
                @error('transmission')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fuel_type" class="block font-label-md text-label-md text-on-surface mb-1">Bahan Bakar</label>
                <select id="fuel_type" name="fuel_type" required
                        class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary">
                    <option value="bensin" @selected(old('fuel_type', 'bensin') === 'bensin')>Bensin</option>
                    <option value="diesel" @selected(old('fuel_type') === 'diesel')>Diesel</option>
                    <option value="hybrid" @selected(old('fuel_type') === 'hybrid')>Hybrid</option>
                    <option value="listrik" @selected(old('fuel_type') === 'listrik')>Listrik (EV)</option>
                </select>
                @error('fuel_type')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="seat_capacity" class="block font-label-md text-label-md text-on-surface mb-1">Kapasitas Penumpang (Kursi)</label>
                <input id="seat_capacity" name="seat_capacity" type="number" min="1" max="20" required value="{{ old('seat_capacity', 5) }}"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('seat_capacity')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="daily_rate" class="block font-label-md text-label-md text-on-surface mb-1">Tarif Sewa per Hari (Rp)</label>
                <input id="daily_rate" name="daily_rate" type="number" min="0" required value="{{ old('daily_rate', 450000) }}"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('daily_rate')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="late_fee_per_hour" class="block font-label-md text-label-md text-on-surface mb-1">Tarif Denda per Jam (Rp)</label>
                <input id="late_fee_per_hour" name="late_fee_per_hour" type="number" min="0" required value="{{ old('late_fee_per_hour', 50000) }}"
                       class="w-full h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary" />
                @error('late_fee_per_hour')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block font-label-md text-label-md text-on-surface mb-1">Foto Kendaraan (Opsional)</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full h-11 px-space-sm py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-secondary/10 file:text-secondary file:font-label-sm file:font-semibold" />
                <p class="mt-1 font-label-sm text-label-sm text-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2MB.</p>
                @error('image')
                    <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block font-label-md text-label-md text-on-surface mb-1">Deskripsi Kendaraan</label>
            <textarea id="description" name="description" rows="3" placeholder="Spesifikasi unggulan, kondisi interior, dan kelengkapan unit..."
                      class="w-full p-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md border border-outline-variant/40 focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary resize-none">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 font-body-sm text-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-space-sm pt-space-sm border-t border-surface-container">
            <a href="{{ route('admin.vehicles.index') }}"
               class="px-space-md py-space-sm rounded-lg text-center font-label-md text-on-surface-variant hover:bg-surface-container">
                Batal
            </a>
            <button type="submit"
                    class="px-space-lg py-space-sm rounded-lg bg-secondary text-on-secondary font-label-md font-bold hover:bg-secondary-container shadow-sm inline-flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">save</span>
                <span>Simpan Kendaraan</span>
            </button>
        </div>
    </form>
</div>
@endsection
