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

    <div class="fixed top-0 left-0 z-50 w-full h-14 bg-[#252F37] border-b-4 border-[#191F25]">
        <div class="flex justify-between items-center h-full px-4">
            <a href="#" class="text-black font-bold text-lg  flex items-center space-x-2">
                <img src="{{ asset('images/risk-of-rain-2.png') }}" alt="logo" class="h-14 w-auto">
                <p class="text-shadow-[1px_1px_0px_rgba(0,0,0,1)] text-[30px] text-white">Risk of Wiki</p>
            </a>

            <div class="ml-4 flex min-w-0 flex-1 justify-end gap-2">
                <div class="border-3 border-white w-full max-w-md h-10 p-1 bg-black flex items-stretch">
                    <input class="border-2 flex-1 px-2 py-1 focus:outline-none"
                        placeholder="Search..." type="text" name="search"
                        id="search" autocomplete="off">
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
    <section class="relative z-10 mx-4 mt-16 grid grid-cols-1 gap-4 lg:grid-cols-[12rem_minmax(0,1fr)]">
        <x-corner-frame>
            <aside class="relative bg-[#252F37] p-4">
                <h2 class="mb-3 font-bold">Navigation</h2>
                <nav class="flex flex-col gap-2">
                    <a href="#" class="bg-[#344651] p-2 hover:bg-[#465d6b]">Main Page</a>
                    <a href="#" class="bg-[#344651] p-2 hover:bg-[#465d6b]">Items</a>
                    <a href="#" class="bg-[#344651] p-2 hover:bg-[#465d6b]">Survivors</a>
                    <a href="#" class="bg-[#344651] p-2 hover:bg-[#465d6b]">Monsters</a>
                </nav>
            </aside>
        </x-corner-frame>

        <x-corner-frame class="p-4">

            <main class="relative min-w-0 bg-[#252F37] p-4">
                <h2 class="font-bold">Navigation</h2>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident alias, dolorem voluptas dolorum
                    odit aliquid dolor numquam explicabo vero! A repellat incidunt dolore quam, pariatur ab inventore
                    suscipit sint at!
                </p>

            </main>
        </x-corner-frame>

    </section>


    {{-- Background --}}
    <img src="{{ asset('images/titanic_plains1.png') }}"
        class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Titanic Plains">

</body>

</html>