@props([
    'primary' => null,
    'primary_desc' => null,
    'secondary' => null,
    'secondary_desc' => null,
    'utility' => null,
    'utility_desc' => null,
    'special' => null,
    'special_desc' => null,
])

@if($primary || $secondary || $utility || $special)
    <x-corner-frame class="bg-[#40515D]! p-4">
        <h1 class="text-[32px] font-bold leading-none">Abilities</h1>
        <hr class="my-1 border-t-2 border-[#929292]">

        @if($primary)
            <h1 class="text-[32px] font-bold leading-10 pt-4">Primary: {{ $primary }}</h1>
            <div class="space-y-4 text-[18px] leading-5">
                <p>{{ $primary_desc }}</p>
            </div>

        @endif

        @if($secondary)
            <h1 class="text-[32px] font-bold leading-10 pt-4">Secondary: {{ $secondary }}</h1>
            <div class="space-y-4 text-[18px] leading-5">
                <p>{{ $secondary_desc }}</p>
            </div>

        @endif

        @if($utility)
            <h1 class="text-[32px] font-bold leading-10 pt-4">Utility: {{ $utility }}</h1>
            <div class="space-y-4 text-[18px] leading-5">
                <p>{{ $utility_desc }}</p>
            </div>

        @endif

        @if($special)
            <h1 class="text-[32px] font-bold leading-10 pt-4">Special: {{ $special }}</h1>
            <div class="space-y-4 text-[18px] leading-5">
                <p>{{ $special_desc }}</p>
            </div>

        @endif

    </x-corner-frame>
@endif