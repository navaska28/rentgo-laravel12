@props([
    'vehicle',
    'aspect' => 'aspect-video',
    'iconSize' => 'text-[56px]',
    'imgClass' => '',
])

@php
    $isMotor = str_contains(strtolower($vehicle?->category?->slug ?? ''), 'motor');
    $icon = $isMotor ? 'two_wheeler' : (($vehicle?->fuel_type ?? '') === 'listrik' ? 'electric_car' : 'directions_car');
    $altText = trim(($vehicle?->brand ?? '') . ' ' . ($vehicle?->model ?? 'Kendaraan RentGo'));
    $rawImage = $vehicle?->image_url;
    $resolvedImageUrl = null;

    if (!empty($rawImage)) {
        $resolvedImageUrl = \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://', '/'])
            ? $rawImage
            : asset('storage/' . ltrim($rawImage, '/'));
    }
@endphp

<div {{ $attributes->merge(['class' => 'relative w-full ' . $aspect . ' bg-gradient-to-br from-surface-container-low via-surface-container to-surface-container-high overflow-hidden flex items-center justify-center']) }}>
    @if($resolvedImageUrl)
        <img src="{{ $resolvedImageUrl }}"
             alt="{{ $altText }}"
             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
             class="w-full h-full object-cover {{ $imgClass }}" />
    @endif

    <div class="{{ $resolvedImageUrl ? 'hidden ' : '' }}w-full h-full flex flex-col items-center justify-center gap-1.5 px-3 text-center select-none">
        <span class="material-symbols-outlined {{ $iconSize }} text-secondary/75">{{ $icon }}</span>
        @if(!empty($vehicle?->plate_number))
            <span class="font-label-sm text-label-sm px-2.5 py-0.5 rounded-full bg-surface-container-lowest/85 text-on-surface font-mono shadow-sm">
                {{ $vehicle->plate_number }}
            </span>
        @endif
    </div>
</div>
