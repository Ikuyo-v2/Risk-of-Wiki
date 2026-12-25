<!DOCTYPE html>
<html lang="en" class="h-full overscroll-y-none">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link class="" rel="icon" type="image/risk-of-rain-2.png" href="{{ asset('images/risk-of-rain-2.png') }}">
    <title>Risk of Wiki</title>
</head>

<body class="flex min-h-full flex-col bg-black text-shadow-[1px_1px_0px_rgba(0,0,0,1)] text-white font-bombardier text-lg overscroll-y-none">
<header class="fixed top-0 left-0 z-50 h-14 w-full border-b-4 border-[#929292] bg-[#252F37]">
    <div class="flex h-full items-center justify-between px-4">
        <a href="#" class="flex items-center space-x-2 text-lg font-bold text-black">
            <img src="{{ asset('images/risk-of-rain-2.png') }}" alt="Risk of Rain 2 logo" class="h-14 w-auto">
            <p class="text-[30px] text-white text-shadow-[1px_1px_0px_rgba(0,0,0,1)]">Risk of Wiki</p>
        </a>

        <div class="ml-4 flex min-w-0 flex-1 justify-end gap-2">
            <div class="flex h-10 w-full max-w-md items-stretch border-3 border-white p-1">
                <input
                    class="flex-1 border-2 bg-black px-2 py-1 focus:outline-none"
                    placeholder="Search..."
                    type="text"
                    name="search"
                    id="search"
                    autocomplete="off"
                >
            </div>

            <a href="#" class="flex h-10 w-30 border-3 border-white p-1">
                <div class="flex items-center">
                    <p class="px-2 text-left">User11</p>
                </div>
            </a>
        </div>
    </div>
</header>
