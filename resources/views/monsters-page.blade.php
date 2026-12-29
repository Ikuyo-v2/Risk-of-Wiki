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
                            <td class="text-[24px] pr-8 whitespace-nowrap">Health</td>
                            <td class="text-[18px]">1615 (+485 per level) </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Health Regen</td>
                            <td class="text-[18px]">0.6 (+0.12 per level)</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Damage</td>
                            <td class="text-[18px]">35 (+7 per level) </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Speed</td>
                            <td class="text-[18px]">8 m/s</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Armor</td>
                            <td class="text-[18px]">0</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Family</td>
                            <td class="text-[18px]">Lunar</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">DLC</td>
                            <td class="text-[18px]">Base Game</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <p class="text-[18px] text-[#929292] text-center leading-5">
                    Zenith Designs
                </p>
            </div>
        </div>
    </div>

    <div class="pt-10 grid grid-cols-1 gap-8">



        <x-monster-abiltiy-column primary="Twinshot Attack"
            primary_desc="The Lunar Chimera charges his cannons for 3 seconds and then fires 10 explosive balls at 0.15s intervals. Both timings scale with attack speed. Each projectile moves in wavey pattern at 40m/s and explodes upon impact or after 5 seconds dealing 100% damage with a proc coefficient of 1.0 in a radius of 8m with sweet spot falloff. The skill has a cooldown of 3 seconds, which starts when the charge up time finishes. "
            secondary="Lunar Shell"
            secondary_desc="Bright light flashes surround the Lunar Chimera which then make it glow light blue and 4 shields appear rotating around it similar to Rose Buckler Rose Buckler's effect. This is an unused buff called Lunar Shell, which caps any incoming instance of damage to 10% of the holder's max health. This skill has a cooldown of 30 seconds, which does not start for 2.4 seconds since its activation. This duration scales with attack speed. "
            utility="Exhausting Stream"
            utility_desc="exhaust and cooling the cannons, shoots a high preassure stream out of the body in every direction, knocking back enemies and recharges every abiity on cooldown. this skill forces the player to pay attention to the Lunar Chimera's body and its exhausts, as it will be a tell for when the Lunar Chimera is about to use this skill. This skill has a cooldown of 60 seconds. "
            special="Perfected design"
            special_desc="The Lunar Chimera redesigns its form into one of the other two forms after dying, redesigning takes 30 seconds and will fails if damaged and will truly dies if it takes damage during the redesigning process. The Lunar Chimera can only redesign into one of the other two forms, and cannot redesign into its original form. This skill has a cooldown of 120 seconds. "></x-monster-abiltiy-column>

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