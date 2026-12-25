@include('partials.header')

<x-main-layout name="aa" category="Home" icon_image="titanic_plains1.png">
    a
</x-main-layout>

{{-- Background --}}
<img src="{{ asset('images/titanic_plains1.png') }}"
    class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Background">

@include('partials.footer')
