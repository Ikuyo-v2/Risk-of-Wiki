@props([
    'passive' => null,
    'passive_desc' => null,
    'passive_cooldown' => null,
    'passive_proc' => null,
    'passive_img' => null,

    'primary' => null,
    'primary_desc' => null,
    'primary_cooldown' => null,
    'primary_proc' => null,
    'primary_img' => null,

    'secondary' => null,
    'secondary_desc' => null,
    'secondary_cooldown' => null,
    'secondary_proc' => null,
    'secondary_img' => null,

    'utility' => null,
    'utility_desc' => null,
    'utility_cooldown' => null,
    'utility_proc' => null,
    'utility_img' => null,

    'special' => null,
    'special_desc' => null,
    'special_cooldown' => null,
    'special_proc' => null,
    'special_img' => null,

    'drone' => null,
    'drone_desc' => null,
    'drone_cooldown' => null,
    'drone_proc' => null,
    'drone_img' => null,
])

@if($passive || $primary || $secondary || $utility || $special|| $drone)
    <div class="bg-[#40515D] p-4">
        <x-corner-frame class="bg-[#252F37]! p-2">
            <h1 class="text-[32px] font-bold leading-none">Abilities</h1>
            <hr class="my-1 border-t-2 border-[#929292]">

            @foreach([
                ['label' => 'Passive', 'name' => $passive, 'desc' => $passive_desc, 'cooldown' => $passive_cooldown, 'proc' => $passive_proc, 'img' => $passive_img],
                ['label' => 'Primary', 'name' => $primary, 'desc' => $primary_desc, 'cooldown' => $primary_cooldown, 'proc' => $primary_proc, 'img' => $primary_img],
                ['label' => 'Secondary', 'name' => $secondary, 'desc' => $secondary_desc, 'cooldown' => $secondary_cooldown, 'proc' => $secondary_proc, 'img' => $secondary_img],
                ['label' => 'Utility', 'name' => $utility, 'desc' => $utility_desc, 'cooldown' => $utility_cooldown, 'proc' => $utility_proc, 'img' => $utility_img],
                ['label' => 'Special', 'name' => $special, 'desc' => $special_desc, 'cooldown' => $special_cooldown, 'proc' => $special_proc, 'img' => $special_img],
                ['label' => 'drone', 'name' => $drone, 'desc' => $drone_desc, 'cooldown' => $drone_cooldown, 'proc' => $drone_proc, 'img' => $drone_img],
            ] as $ability)
                @if($ability['name'])
                <h1 class="text-[32px] font-bold leading-10 pt-4">
                    <p class="pl-4 bg-[#536674]">
                        Type: {{ $ability['name'] }}
                    </p>
                </h1>
                <div class="flex content-center gap-5 bg-[#40515D]">
                    <div class="p-2">
                        <img src="{{ $ability['img'] ?: asset('images/' . strtolower($ability['label']) . '.png') }}" alt="{{ strtolower($ability['label']) }}">
                    </div>

                    <table class="space-y-4 text-[20px] leading-5">

                        <tbody>
                            <tr>
                                <td class="pr-8 whitespace-nowrap">Type</td>
                                <td class="">{{ $ability['label'] }}</td>
                            </tr>
                            @if ($ability['desc'])
                                <tr>
                                    <th class="pr-8 text-left whitespace-nowrap">Desc</th>
                                    <th class="">{{ $ability['desc'] }}</th>
                                </tr>
                            @endif

                            @if ($ability['proc'])
                                <tr>
                                    <td class="pr-8 whitespace-nowrap">Proc</td>
                                    <td class="">{{ $ability['proc'] }}</td>
                                </tr>
                            @endif

                            @if ($ability['cooldown'])
                                <tr>
                                    <td class="pr-8 whitespace-nowrap">Cooldown</td>
                                    <td class="">{{ $ability['cooldown'] }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @endif
            @endforeach
    </div>




    </x-corner-frame>
@endif