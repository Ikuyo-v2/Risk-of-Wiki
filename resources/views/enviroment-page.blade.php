<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link class="" rel="icon" type="image/risk-of-rain-2.png" href="{{ asset('images/risk-of-rain-2.png') }}">
    <title>Risk of Wiki</title>
</head>

<body class="bg-black text-shadow-[1px_1px_0px_rgba(0,0,0,1)] text-white font-bombardier text-lg overscroll-none">

    <div class="fixed top-0 left-0 z-50 w-full h-14 bg-[#252F37] border-b-4 border-[#929292]">
        <div class="flex justify-between items-center h-full px-4">
            <a href="#" class="text-black font-bold text-lg  flex items-center space-x-2">
                <img src="{{ asset('images/risk-of-rain-2.png') }}" alt="logo" class="h-14 w-auto">
                <p class="text-shadow-[1px_1px_0px_rgba(0,0,0,1)] text-[30px] text-white">Risk of Wiki</p>
            </a>

            <div class="ml-4 flex min-w-0 flex-1 justify-end gap-2">
                <div class="border-3 border-white w-full max-w-md h-10 p-1  flex items-stretch">
                    <input class="border-2 flex-1 px-2 py-1 focus:outline-none bg-black" placeholder="Search..."
                        type="text" name="search" id="search" autocomplete="off">
                </div>

                <a href="#" class="border-3 border-white w-30 h-10 p-1 flex">
                    <div class=" flex items-center">
                        <p class="px-2 text-left">User11</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <section
        class="relative z-10 pt-10 mx-8 mt-20 grid grid-cols-1 gap-4 lg:grid-cols-[12rem_minmax(0,1fr)] lg:items-start">
        <x-corner-frame class="lg:sticky lg:top-20 lg:self-start">
            <aside class="relative bg-[#252F37] px-3 pb-3 pt-1 ">
                <h2 class="text-center text-[24px] mb-0 font-bold">Navigation</h2>
                <nav class="flex flex-col gap-2">
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Main Page</p>
                        </div>
                    </a>
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Random Page</p>
                        </div>
                    </a>
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Admin Board</p>
                        </div>
                    </a>
                </nav>
                <br>
                <h2 class="text-center text-[24px] mb-0 font-bold">Content</h2>
                <nav class="flex flex-col gap-2">
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Items</p>
                        </div>
                    </a>
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Survivors</p>
                        </div>
                    </a>
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Monsters</p>
                        </div>
                    </a>
                    <x-corner-frame corner-color="#FFE651" class="border-3 border-[#867926]! bg-[#4E6273]! px-1 py-1">
                        <a href="#"
                            class="block rounded-[3px] bg-[#40515D] pl-3 py-1 text-[24px] leading-none hover:bg-[#4E6273]">
                            <p>Enviroment</p>
                        </a>
                    </x-corner-frame>
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Drones</p>
                        </div>
                    </a>
                    <a href="#" class="text-[24px] bg-[#4E6273] border-3 border-[#929292] px-0.75 py-0.75">
                        <div class="bg-[#40515D] rounded-[3px] pl-3 py-1 leading-none hover:bg-[#4E6273]">
                            <p>Interactables</p>
                        </div>
                    </a>
                </nav>
                <br>
            </aside>
        </x-corner-frame>

        <div>
            <x-corner-frame class=" bg-[#4E6273]!">
                <div class="flex flex-row">
                    <div class="bg-[#4E6273] pb-1">
                        <div class="w-fit h-fit border-4 border-[#252F37] p-1 mt-3 mx-5">
                            <x-corner-frame class=" w-fit">
                                <img src="{{asset('images/void_locus1.png')}}" class="w-15 h-15 object-cover"
                                    alt="content">
                            </x-corner-frame>
                        </div>
                    </div>

                    <div class="pb-1 pt-3 flex flex-col justify-center gap-0 items-start">
                        <h1 class="text-[32px] font-bold leading-none">Void Locus</h1>
                        <h1 class="text-[#929292] text-[24px] font-bold leading-none">Enviroment</h1>

                    </div>
                </div>


                <main class="relative min-w-0 bg-[#40515D] p-5">
                    <div class="bg-[#252F37] pb-30 p-8 shadow-[inset_0_0_6px_rgba(0,0,0,0.8)]">
                        <div class="grid gap-4 grid-cols-2 lg:items-start">
                            <x-corner-frame class="bg-[#40515D]! p-4">
                                <h1 class="text-[32px] font-bold leading-none">Void Locus</h1>
                                <hr class="my-1 border-t-2 border-[#929292]">
                                <p class="leading-5 text-[18px]">
                                    Void Locus is a Hidden Realm Environment introduced in Survivors of the Void. It can
                                    be accessed through the Void Portal after breaching all 9 cells in the Void Fields,
                                    after rejecting the Solus Heart's offer in Neural Sanctum, as a randomly spawning
                                    portal after a teleporter event with a 10% chance from Stage 7 onwards (it is likely
                                    this is an off-by-one error as the intended behavior was to be spawnable after
                                    looping), or as a possible Lunar Seer option in the Bazaar Between Time. It contains
                                    many Void Potentials and Cradles in place of chests, and is inhabited by Void
                                    monsters.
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
                                        <p class="text-18 px-4">Cell IIIVIIIIIILVIIIVLVILIVLLLVVVILIVLI</p>
                                    </div>
                                    <a href="#">
                                        <img src="{{asset('images/next.svg')}}" alt="next"></a>
                                </div>
                                <div class=" border-x-4 border-b-4 border-[#40515D] p-4">
                                    <table class="">
                                        <tbody>
                                            <tr>
                                                <td class="text-[24px] pr-8 whitespace-nowrap">Stage</td>
                                                <td class="text-[18px]">Hidden Realm</td>
                                            </tr>
                                            <tr>
                                                <td class="text-[24px] pr-8 whitespace-nowrap">Soundtrack</td>
                                                <td class="text-[18px]">A Placid Island of Ignorance</td>
                                            </tr>
                                            <tr>
                                                <td class="text-[24px] pr-8 whitespace-nowrap">Native Monsters</td>
                                                <td class="text-[18px]">4</td>
                                            </tr>
                                            <tr>
                                                <td class="text-[24px] pr-8 whitespace-nowrap">DLC</td>
                                                <td class="text-[18px]">SoTV</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <p class="text-[18px] text-[#929292] text-center leading-5">
                                        The Void Locus contains many Void Potentials and Cradles in place of chests, and
                                        is inhabited by Void monsters.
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
                                                <img src="{{asset('images/void_reaver.png')}}" class="w-20 h-auto"
                                                    alt="interactables"></a>
                                        </x-corner-frame>
                                        <p class="pl-4 text-[24px]">Void Reaver</p>
                                    </div>

                                    <div class="flex items-center">
                                        <x-corner-frame class="w-fit p-0">
                                            <a href="#">
                                                <img src="{{asset('images/void_jailer.png')}}" class="w-20 h-auto"
                                                    alt="interactables"></a>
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
                                                <img src="{{asset('images/void_cradles.png')}}" class="w-20 h-auto"
                                                    alt="interactables"></a>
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
                                                <img src="{{asset('images/void_stalk.png')}}" class="w-20 h-auto"
                                                    alt="interactables"></a>
                                        </x-corner-frame>
                                        <p class="pl-4 text-[24px]">Void Stalk</p>
                                    </div>

                                    <div class="flex items-center">
                                        <x-corner-frame class="w-fit p-0">
                                            <a href="#">
                                                <img src="{{asset('images/void_signal.png')}}" class="w-20 h-auto"
                                                    alt="interactables"></a>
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
                    </div>
                </main>
            </x-corner-frame>
        </div>


    </section>


    {{-- Background --}}
    <img src="{{ asset('images/void_locus1.png') }}"
        class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

</body>

</html>