@include('partials.header')

<x-main-layout name="Artificer" category="Survivors" icon_image="titanic_plains1.png">
    <div class="grid gap-4 grid-cols-2 lg:items-start">
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Artificer</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <p class="leading-5 text-[18px]">
                Artificer is a playable character in Risk of Rain 2.

                Wielding a diverse armament of destructive skills, Artificer's strength lies in her devastating offense
                that can break through even the bulkiest of enemies, aided by the versatile Snapfreeze. However, her
                power comes at the cost of survivability, as she has no defensive or movement skills aside from her
                high-flying Ion Surge, so the player must be adept at dodging and be especially aware of their
                surroundings.

                Completing the Pause. challenge will unlock Artificer as a playable survivor.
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
                    <img class="w-8 h-auto" src="{{asset('images/bullet.png')}}" alt="bullet">
                    <p class="text-18 px-4">..and so she vanished, her place forever vacant</p>
                </div>
                <a href="#">
                    <img src="{{asset('images/next.svg')}}" alt="next"></a>
            </div>
            <div class=" border-x-4 border-b-4 border-[#40515D] p-4">
                <table class="">
                    <tbody>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Health</td>
                            <td class="text-[18px]">110 (+33 per level) </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Health Regen</td>
                            <td class="text-[18px]">0.6/s (+0.12 per level)</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Damage</td>
                            <td class="text-[18px]">12 (+2.4 per level) </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Speed</td>
                            <td class="text-[18px]">7 m/s </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Armor</td>
                            <td class="text-[18px]">0</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">DLC</td>
                            <td class="text-[18px]">Base Game</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <p class="text-[18px] text-[#929292] text-center leading-5">
                    Herald of the House Beyond
                </p>
            </div>
        </div>
    </div>


    <div class="pt-10 grid grid-cols-1 gap-8">
        <x-survivor-ability
            passive="ENV Suit"
            passive_desc="Holding the Jump key causes the Artificer to hover in the air."
            passive_cooldown=""
            passive_proc=""
            passive_img="{{ asset('images/passive.png') }}"
            primary="Flame Bolt"
            primary_desc="Ignite. Rapid. Fire a bolt for 280% damage. Hold up to 4."
            primary_cooldown="1.3s"
            primary_proc="1.0"
            primary_img="{{ asset('images/primary.png') }}"
            secondary="Charged Nano-Bomb"
            secondary_desc="Stunning. Charge up a exploding nano-bomb that deals 400%-2000% damage."
            secondary_cooldown="5s"
            secondary_proc="1.0"
            secondary_img="{{ asset('images/secondary.png') }}"
            utility="Snapfreeze"
            utility_desc="Freezing. Create a barrier that hurts enemies for 100% damage."
            utility_cooldown="12s"
            utility_proc="1.0 x 12"
            utility_img="{{ asset('images/utility.png') }}"
            special="Flamethrower"
            special_desc="Ignite. Burn all enemies in front of you for 2000% damage."
            special_cooldown="5s"
            special_proc="1.0 x 22+"
            special_img="{{ asset('images/special.png') }}"
        >
        </x-survivor-ability>


        <x-lore-column
            lore="With the intense belief that heaven is a planet, not a mystical place, the High Court search deep into space for the Promised Land. 

            Intensely driven by both dogma and science, the High Court holds amazing technological marvels - with nearly all of them hidden deep within their halls. 

            he House Beyond represents the most ambitious of the High Court's followers, spearheading Zone 5 deep space travel. With the advantage of their unique ENV Suit, the House Beyond have gone deeper in space than any other House in the High Court by an order of magnitude. The ENV Suit, worn by the Artificers of the High Court, is an engineering marvel - able to calibrate to the conditions of any environment. The technology behind the ENV Suit, like all other High Court technology, is still undisclosed.">
        </x-lore-column>

    </div>

</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')