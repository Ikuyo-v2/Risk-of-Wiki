@include('partials.header')

<x-main-layout name="Risk of Wiki" category="" icon_image="risk-of-rain-2.png">
    <div class="grid gap-4 grid-cols-2 lg:items-start">
        <div>
            <x-corner-frame class="bg-[#40515D]! p-4">
                <h1 class="text-[32px] font-bold leading-none">Risk of Wiki</h1>
                <hr class="my-1 border-t-2 border-[#929292]">
            </x-corner-frame>
            <br>

            <x-corner-frame class="bg-[#40515D]! p-4">
                <h1 class="text-[32px] font-bold leading-none">Welcome to Risk of Wiki!</h1>
                <hr class="my-1 border-t-2 border-[#929292]">
                <p class="leading-5 text-[18px]">
                    Risk of wiki is about the indie rogue-like game Risk of Rain 2. Here, you'll find all the data you
                    need about each survivor, item, monster and much more.
                    <br>
                    <br>
                    Risk of Rain 2 follows the crew of UES : Safe Travels as they try to find UES : Contact Light and
                    any survivors along their path. They have to try and survive the hostile wildlife and environment as
                    difficulty increases over time, navigating Petrichor V via the teleporters strewn across the entire
                    planet. The crew loop endlessly through many distinct environments, but end upon the moon to defeat
                    mithrix
                </p>
            </x-corner-frame>
        </div>
        <div>
            <x-corner-frame>
                <img src="{{asset('images/risk-of-rain-2_banner.png')}}" alt="">
            </x-corner-frame>
        </div>
    </div>

    <div class="pt-10 grid grid-cols-1 gap-8">
        <x-corner-frame class="bg-none! p-4">
            <h1 class="text-[32px] text-center font-bold leading-none">Contents</h1>
            <div class="grid grid-cols-3 pt-4 gap-3">

                <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/survivor.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px] ">Survivors</p>
                </div>

                <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/item.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px] ">Items</p>
                </div>

                <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/drone.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px] ">Drones</p>
                </div>

                <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/monster.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px] ">Monsters</p>
                </div>

                <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/enviroment.png')}}" class="w-20 h-20 object-cover"
                                alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px] ">Enviroments</p>
                </div>

                <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                    <x-corner-frame class="w-fit p-0">
                        <a href="#">
                            <img src="{{asset('images/interactable.png')}}" class="w-20 h-auto" alt="interactables"></a>
                    </x-corner-frame>
                    <p class="pl-4 text-[24px] ">Interactables</p>
                </div>

            </div>
        </x-corner-frame>

        <x-corner-frame class="bg-none! p-4">
            <h1 class="text-[32px] text-center font-bold leading-none">Survivors</h1>
            <div class="grid grid-cols-7 pt-4 gap-5">

                @foreach (range(1, 21) as $survivor)
                    <x-corner-frame class="w-fit p-0 bg-[#252F37]!">
                        <a href="#">
                            <img src="{{ asset('images/survivors/' . $survivor . '.png') }}" class="w-30 h-30 "
                                alt="surv"></a>
                    </x-corner-frame>
                @endforeach


            </div>
        </x-corner-frame>

        <div>

            <div>
                <h1 class="text-[30px] text-center">Stage 1</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Stage 2</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Stage 3</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Stage 4</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>



            <div>
                <h1 class="text-[30px] text-center">Stage 5</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Stage 6</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Final Stage</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>


                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Secret Realm</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

            <div>
                <h1 class="text-[30px] text-center">Loop Exclusive Stage</h1>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>

                    <a href="#" class="flex w-fit flex-col items-center">
                        <x-corner-frame class="w-50 h-auto bg-none! p-0!">
                            <img src="{{asset('images/enviroment_placeholder.png')}}" alt="env">
                        </x-corner-frame>
                        <h2 class="mt-1 w-fit text-center">Distant Roost</h2>
                    </a>
                </div>
            </div>

        </div>

        <div class="pt-10 grid grid-cols-1 gap-8">
            <x-corner-frame class="bg-none! p-4">
                <h1 class="text-[32px] text-center font-bold leading-none">Items</h1>
                <div class="grid grid-cols-4 pt-4 gap-3">

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/common.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Common item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/uncommon.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Uncommon Item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/legendary.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Legendary Item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/boss.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Boss Item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/equipment.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Equipment</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/lunar.png')}}" class="w-20 h-20 object-cover"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Lunar Item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/void.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Void Item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/hallowed.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Hallowed Item</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/ntormat.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">N'Tormat Pages</p>
                    </div>

                    <div class="flex items-center bg-[#40515D]! border-4 border-[#929292] p-2">
                        <x-corner-frame class="w-fit p-0">
                            <a href="#">
                                <img src="{{asset('images/items/hex.png')}}" class="w-20 h-auto"
                                    alt="interactables"></a>
                        </x-corner-frame>
                        <p class="pl-4 text-[24px] ">Hexes</p>
                    </div>

                </div>
            </x-corner-frame>
        </div>





</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')