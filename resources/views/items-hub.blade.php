@include('partials.header')

<x-main-layout name="Rejuvenation Rack" category="Items" icon_image="titanic_plains1.png">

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


        <div class="pt-10 grid grid-cols-1 gap-8">
            
        </div>

    </div>


</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')
