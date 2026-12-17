<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                <a href="#" class="border-3 border-white w-full max-w-md h-10 p-1 bg-black flex items-stretch">
                    <div class="border-2 flex-1 flex items-center">
                        <p class="px-2 text-left">search</p>
                    </div>
                </a>
                <a href="#" class="border-3 border-white w-30 h-10 p-1 flex">
                    <div class=" flex items-center">
                        <p class="px-2 text-left">User11</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <img src="{{ asset('images/titanic_plains1.png') }}"
        class="fixed top-14 left-0 z-0 h-[calc(100vh-3.5rem)] w-full object-cover" alt="Titanic Plains">
</body>

</html>