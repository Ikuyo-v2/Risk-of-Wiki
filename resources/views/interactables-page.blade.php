@include('partials.header')

<x-main-layout name="Large Chest" category="Interactables" icon_image="large_chest.png">

    <div class="grid gap-4 grid-cols-2 lg:items-start">
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Large Chest</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <p class="leading-5 text-[18px]">
                Large Chests cost twice as much as Small Chests and are less common, but they always contain an item of
                at least uncommon rarity and have a greatly increased chance to contain a legendary item.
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



        {{--- Lore Column --}}
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Deep Void Signal</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <div class="space-y-4 text-[18px] leading-5">
                <p>
                    The Void Locus contains 4 randomly placed Deep Void Signals, which act very
                    similar to the Cells in the Void Fields. Once one is activated, a protective
                    bubble forms around the Signal, the entire Void Locus fills with Void Fog that
                    will continuously damage all players and their allies that are not inside the
                    bubble's radius, and multiple Void enemies are spawned. The player(s) will have
                    to remain inside the bubble until the Signal is fully charged. After one has
                    finished charging, the air in the Void Locus will be safe again until another
                    Signal is activated. Once all four are charged, another Void Portal will form
                    near the top of the Hidden Realm, leading to SotV IconThe Planetarium The
                    Planetarium.
                </p>
            </div>
        </x-corner-frame>


        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Monsters</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <div class="grid grid-cols-2 gap-10 pt-4 pr-20">

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_reaver.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Reaver</p>
                </div>

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_jailer.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Jailer</p>
                </div>

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_barnacles.png')}}" class="w-20 h-auto"
                                alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Barnacles</p>
                </div>

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_devastator.png')}}" class="w-20 h-auto"
                                alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Devastator</p>
                </div>

            </div>
        </x-corner-frame>

        {{--- list Column --}}
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Interactables</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <div class="grid grid-cols-2 gap-10 pt-4 pr-20">

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_cradles.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Cradles</p>
                </div>

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_potential.png')}}" class="w-20 h-auto"
                                alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Potential</p>
                </div>

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_stalk.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Stalk</p>
                </div>

                <div class="flex items-center">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/void_signal.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px]">Void Signal</p>
                </div>

            </div>
        </x-corner-frame>

        {{--- Lore Column --}}
        <x-corner-frame class="bg-[#40515D]! p-4">
            <h1 class="text-[32px] font-bold leading-none">Lore</h1>
            <hr class="my-1 border-t-2 border-[#929292]">
            <div class="space-y-4 text-[18px] leading-5">
                <p>
                    I just saw a portal and I just… decided to step through. Why? Because I’m a
                    moron,
                    that’s why.
                </p>
                <p>
                    The fog keeps it stable – the cells and the joints. The cradles. They like the
                    fog.
                </p>
                <p>
                    I’ve tried choking them – stop the fog- but they last a while. A lot longer than
                    I’d
                    survive in the fog. Couple hours, maybe.
                </p>
                <p>
                    The cradle goo is sustainable – I feed it, and in return it gives me food.
                    Tastes
                    like clam chowder, sorta.
                </p>
                <p>
                    I see things come and go, ferried by giant beasts. When they swim close, I can
                    see
                    inside. I’ve seen creatures and weapons and ships – ferried from the dark end to
                    the
                    light. Seen planets and moons, too. Not sure where they’re taking it all. Swear
                    I
                    saw a CHEF bot once.
                </p>
                <p>Anyways, uh… where do I go from here?</p>
            </div>
        </x-corner-frame>

    </div>

</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')