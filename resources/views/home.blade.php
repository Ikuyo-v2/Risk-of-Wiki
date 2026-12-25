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



</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')