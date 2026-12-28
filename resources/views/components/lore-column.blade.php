@props(['lore' => ''])

<x-corner-frame class="bg-[#40515D]! p-4">
    <h1 class="text-[32px] font-bold leading-none">Lore</h1>
    <hr class="my-1 border-t-2 border-[#929292]">
    <div class="whitespace-pre-line text-[18px] leading-5">{{ trim($lore) }}</div>
</x-corner-frame>