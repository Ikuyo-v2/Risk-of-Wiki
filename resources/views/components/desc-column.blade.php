@props(['title', 'description'])

<x-corner-frame class="bg-[#40515D]! p-4">
    <h1 class="text-[32px] font-bold leading-none">{{ $title }}</h1>
    <hr class="my-1 border-t-2 border-[#929292]">
    <div class="space-y-4 text-[18px] leading-5">
        <p>
            {{ $description }}
        </p>
    </div>
</x-corner-frame>