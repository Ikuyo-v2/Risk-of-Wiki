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
    <section class="relative z-10 mx-4 mt-20 grid grid-cols-1 gap-4 lg:grid-cols-[12rem_minmax(0,1fr)] lg:items-start">
        <x-corner-frame>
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

                    <div class="bg-[#252F37] p-4 shadow-[inset_0_0_6px_rgba(0,0,0,0.8)]">
                        <h2 class="font-bold">Navigation</h2>
                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident alias, dolorem voluptas
                            dolorum
                            odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab
                            inventore
                            suscipit sint at! Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt a, nemo
                            laboriosam nobis alias dolorum. Deserunt nulla vel doloremque, aut ab aspernatur a, sapiente
                            numquam
                            quae non quibusdam alias assumenda! Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Provident alias, dolorem voluptas dolorum
                            odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab
                            inventore
                            suscipit sint at! Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt a, nemo
                            laboriosam nobis alias dolorum. Deserunt nulla vel doloremque, aut ab aspernatur a, sapiente
                            numquam
                            quae non quibusdam alias assumenda!Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Provident alias, dolorem voluptas dolorum
                            odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab
                            inventore
                            suscipit sint at! Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt a, nemo
                            laboriosam nobis alias dolorum. Deserunt nulla vel doloremque, aut ab aspernatur a, sapiente
                            numquam
                            quae non quibusdam alias assumenda!Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Provident alias, dolorem voluptas dolorum
                            odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab
                            inventore
                            suscipit sint at! Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt a, nemo
                            laboriosam nobis alias dolorum. Deserunt nulla vel doloremque, aut ab aspernatur a, sapiente
                            numquam
                            quae non quibusdam alias assumenda!Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Provident alias, dolorem voluptas dolorum
                            odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab
                            inventore
                            suscipit sint at! Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt a, nemo
                            laboriosam nobis alias dolorum. Deserunt nulla vel doloremque, aut ab aspernatur a, sapiente
                            numquam
                            quae non quibusdam alias assumenda!Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            Provident alias, dolorem voluptas dolorum
                            odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab
                            inventore
                            suscipit sint at! Lorem, ipsum dolor sit amet consectetur adipisicing elit. Incidunt a, nemo
                            laboriosam nobis alias dolorum. Deserunt nulla vel doloremque, aut ab aspernatur a, sapiente
                            numquam
                            quae non quibusdam alias assumenda!
                        </p>

                    </div>

                </main>
            </x-corner-frame>
        </div>


    </section>


    {{-- Background --}}
    <img src="{{ asset('images/titanic_plains1.png') }}"
        class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Titanic Plains">

</body>

</html>