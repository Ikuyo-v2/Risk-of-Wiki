@include('partials.header')

<x-main-layout name="Lunar Chimera [Golem]" category="Monsters" icon_image="lunar_chimera_golem.png">

    <div class="grid gap-4 grid-cols-2 lg:items-start">
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Large Chest</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <p class="leading-5 text-[18px]">
                Not to be confused with Lunar Chimera (Wisp) Lunar Chimera (Wisp) or Lunar Chimera (Exploder) Lunar
                Chimera (Exploder).

                The Lunar Chimera is a monster, and is part of the Lunar Chimera (Wisp) Lunar Chimera (Golem) Lunar
                Chimera (Exploder) Lunar monster family.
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
                <div class="h-fit flex items-center ">
                    <p class="text-[30px] px-4 text-yellow-300">$50</p>
                </div>
                <a href="#">
                    <img src="{{asset('images/next.svg')}}" alt="next"></a>
            </div>
            <div class=" border-x-4 border-b-4 border-[#40515D] p-4">
                <table class="">
                    <tbody>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Common</td>
                            <td class="text-[18px]">0%</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Uncommon</td>
                            <td class="text-[18px]">80%</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Legendary</td>
                            <td class="text-[18px]">20%</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">DLC</td>
                            <td class="text-[18px]">Base Game</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <p class="text-[18px] text-[#929292] text-center leading-5">
                    Large Chests cost twice as much as Small Chests and are less common, but they always contain an item
                    of at least uncommon rarity and have a greatly increased chance to contain a legendary item.
                </p>
            </div>
        </div>
    </div>

    <div class="pt-10 grid grid-cols-1 gap-8">


        <x-desc-column title="Lunar Chimera [Golem]"
            description="Not to be confused with Lunar Chimera (Wisp) Lunar Chimera (Wisp) or Lunar Chimera (Exploder) Lunar Chimera (Exploder).
            The Lunar Chimera is a monster, and is part of the Lunar Chimera (Wisp) Lunar Chimera (Golem) Lunar Chimera (Exploder) Lunar monster family. ">
        </x-desc-column>

        

        <x-lore-column lore="Your completions of my designs are uneasy, brother. Let me show you their purpose.

           We begin with stone, silver, and fire. Take note of the ratios.

          High speed. Speed is war. 

          Twin cannons – with twin exhausts. We stream their exhausts, for volatility.

          Quadrupeds are easier, and more stable. We maintain that.

            And that, dear brother, is it. No dance. No song. These guardians do not need soul.">
        </x-lore-column>




    </div>

</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')