@props([
    'url'=> '/',
    'icon'=>null ,
    'bgClass' => 'bg-yellow-500',
    'hoverClass' => 'bg-yellow-600',
    'textClass' => 'text-black',
    'mobile' => null
    ])

@if($mobile)
    <a href="{{$url}}" class="{{$bgClass}} hover:{{$hoverClass}}
                {{$textClass}} block px-4 py-2">
        @if($icon)
            <i class="fa fa-{{$icon}}"></i>
        @endif
        {{$slot}}
    </a>
@else
    <a href="{{$url}}" class="{{$bgClass}} hover:{{$hoverClass}}
                {{$textClass}} px-4 py-2 rounded hover:shadow-md transition duration-300">
        @if($icon)
            <i class="fa fa-{{$icon}}"></i>
        @endif
        {{$slot}}
    </a>
@endif
