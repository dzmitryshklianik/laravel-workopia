@props([
    'id',
    'name',
    'label'=>null,
    'placeholder'=>'',
    'cols'=>null,
    'rows'=>null,
    'value'=>''
])

<div class="mb-4">
    @if($label)
        <label class="block text-gray-700" for="{{$name}}">{{$label}}</label>
    @endif
    <textarea
        {{$cols ? 'cols='.$cols : ''}}
        {{$rows ? 'rows='.$rows : ''}}
        id="{{$id}}"
        name="{{$name}}"
        class="w-full px-4 py-2 border rounded focus:outline-none @error($name) border-red-500 @enderror"
        placeholder="{{$placeholder}}"
    >{{old($name,$value)}}</textarea>
    @error($name)
    <div class="text-red-500 mt-2 test-sm">{{$message}}</div>
    @enderror
</div>
