@props(['name', 'category', 'icon_image'])


<section
    class="relative z-10 mx-8 mt-20 grid flex-1 grid-cols-1 gap-4 pt-10 lg:grid-cols-[12rem_minmax(0,1fr)] lg:items-start">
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
                            <img src="{{asset('images/' . $icon_image)}}" class="w-15 h-15 object-cover" alt="content">
                        </x-corner-frame>
                    </div>
                </div>

                <div class="pb-1 pt-3 flex flex-col justify-center gap-0 items-start">
                    <h1 class="text-[32px] font-bold leading-none">{{ $name }}</h1>
                    <h1 class="text-[#929292] text-[24px] font-bold leading-none">{{ $category }}</h1>

                </div>
            </div>


            <main class="relative min-w-0 bg-[#40515D] p-5">
                <div class="bg-[#252F37] pb-30 p-8 shadow-[inset_0_0_6px_rgba(0,0,0,0.8)]">

                    {{ $slot }}


                </div>
            </main>
        </x-corner-frame>
    </div>
</section>