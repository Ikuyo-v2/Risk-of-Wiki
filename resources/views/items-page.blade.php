@include('partials.header')

<x-main-layout name="Rejuvenation Rack" category="Items" icon_image="rejuv.png">

    <div class="grid gap-4 grid-cols-2 lg:items-start">
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Rejuvenation Rack</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <p class="leading-5 text-[18px]">
                The Rejuvenation Rack is an item in Risk of Rain 2. It is unlocked and starts appearing in runs after
                completing the Naturopath Challenge.
            </p>
        </x-corner-frame>
        <div>
            <x-corner-frame>
                <img src="{{asset('images/void_locus1.png')}}" alt="">
            </x-corner-frame>
            <div
                class="bg-[#25253F] px-4 py-2 flex justify-between items-center border-x-4 border-b-4 border-[#40515D]">
                <a href="#">
                    <img src="{{asset('images/prev.svg')}}" alt="prev"></a>
                <a href="#">
                    <img src="{{asset('images/next.svg')}}" alt="next"></a>
            </div>
            <div class=" border-x-4 border-b-4 border-[#40515D] p-4">
                <table class="">
                    <tbody>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Rarity</td>
                            <td class="text-[18px]">Legendary</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Category</td>
                            <td class="text-[18px]">Housing</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Stack</td>
                            <td class="text-[18px]">(+100% per stack)</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">DLC</td>
                            <td class="text-[18px]">Base Game</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <p class="text-[18px] text-[#929292] text-center leading-5">
                    Heal +100% (+100% per stack) more.
                </p>
            </div>
        </div>
        </div>


        <div class="pt-10 grid grid-cols-1 gap-8">

            <x-desc-column title="Tips" description="This item synergizes very well with all healing items,
N'kuhana's Opinion
N'kuhana's Opinion
, and
Aegis
Aegis
.
Due to how
Corpsebloom
Corpsebloom
works, this item will cause it to double dip and be an effective 8x increase in healing with a single of each item.

    Assuming the player has at least 1 Corpsebloom, the full formula for how much healing the player receives is DirectHealing ⋅ (Corpseblooms + 1) ⋅ (RejuvenationRacks +1)^2

Unless the player also has an Aegis or N'kuhana's Opinion, they should avoid the
Transcendence
Transcendence
and
Shared Design
Shared Design
. Both of these items effectively negate all healing by turning all health into shields, so the bonus healing would go unused.

    The Aegis gives use to healing by transforming overheals into barriers, and N'kuhana's Opinion can still weaponize healing to attack enemies from afar."></x-desc-column>

            <x-lore-column lore="Nature has a way of nurturing the physical. The mind, by perseverance and dedication.
                The soul, however... is healed by fantasy, and fantasy alone. -Unknown Venetian monk"></x-lore-column>

        </div>

    </div>


</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')
