@props(['cornerColor' => 'white'])

<div {{ $attributes->merge(['class' => 'relative border-4 border-[#929292] bg-[#252F37]']) }}>
    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute -top-[5px] -left-[5px] z-10" aria-hidden="true">
        <path d="M3 13L3 3L13 3" stroke-width="6" stroke="{{ $cornerColor }}" />
    </svg>
    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute -top-[5px] -right-[5px] z-10" aria-hidden="true">
        <path d="M0 3L10 3L10 13" stroke-width="6" stroke="{{ $cornerColor }}" />
    </svg>
    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute -bottom-[5px] -left-[5px] z-10" aria-hidden="true">
        <path d="M13 10H3V0" stroke-width="6" stroke="{{ $cornerColor }}" />
    </svg>
    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute -bottom-[5px] -right-[5px] z-10" aria-hidden="true">
        <path d="M10 0L10 10L-4.37114e-07 10" stroke-width="6" stroke="{{ $cornerColor }}" />
    </svg>

    {{ $slot }}
</div>