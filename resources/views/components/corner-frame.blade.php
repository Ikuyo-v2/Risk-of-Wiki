<div {{ $attributes->merge(['class' => 'relative border-4 border-[#929292] bg-[#252F37]']) }}>
    <img src="{{ asset('images/corner-tl.svg') }}" class="pointer-events-none absolute -top-[5px] -left-[5px] z-10" alt="" aria-hidden="true">
    <img src="{{ asset('images/corner-tr.svg') }}" class="pointer-events-none absolute -top-[5px] -right-[5px] z-10" alt="" aria-hidden="true">
    <img src="{{ asset('images/corner-bl.svg') }}" class="pointer-events-none absolute -bottom-[5px] -left-[5px] z-10" alt="" aria-hidden="true">
    <img src="{{ asset('images/corner-br.svg') }}" class="pointer-events-none absolute -bottom-[5px] -right-[5px] z-10" alt="" aria-hidden="true">

    {{ $slot }}
</div>