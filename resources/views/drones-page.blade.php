@include('partials.header')

<x-main-layout name="Missile Drone" category="Drones" icon_image="titanic_plains1.png">
    <div class="grid gap-4 grid-cols-2 lg:items-start">
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Missile Drone</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <p class="leading-5 text-[18px]">
                The Missile Drone is a Drone that can support the player with extra damage.

                Once purchased, the Missile Drone follows the player's survivor at a close distance and shoots missiles
                at targets. It is possible to bind more than one Missile Drone to the survivor.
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
                            <td class="text-[18px]">225 (+68 per level) </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Health Regen</td>
                            <td class="text-[18px]">7.5 (+1.5 per level) </td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Damage</td>
                            <td class="text-[18px]">14 (+2.8 per level)</td>
                        </tr>
                        <tr>
                            <td class="text-[24px] pr-8 whitespace-nowrap">Speed</td>
                            <td class="text-[18px]">12 m/s</td>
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
                    Launches missiles at nearby enemies.
                </p>
            </div>
        </div>
    </div>


    <div class="pt-10 grid grid-cols-1 gap-8">
        <x-drone-ability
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
            admin="Flamethrower"
            admin_desc="Ignite. Burn all enemies in front of you for 2000% damage."
            admin_cooldown="5s"
            admin_proc="1.0 x 22+"
            admin_img="{{ asset('images/admin.png') }}"
        >
        </x-drone-ability>


        <x-lore-column 
        lore="Return: TC-222 Viper-Model Missile Drone
Tracking Number: 13******
Estimated Delivery: 05132056
Shipping Method: Priority
Shipping Address: Provost Interplanetary Security, Galle, Mars
Shipping Details:

--AUTO-TRANSCRIPTION FROM PERSONAL RECORDER--
Lil Snippys been holding down the homestead real nice-like, til one day the computer mistakes the hounds for those boars that come onto the property. Last time we trust one of these - not lookin for a fix. Best call up your attorneys."
        ></x-lore-column>


    </div>

</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')