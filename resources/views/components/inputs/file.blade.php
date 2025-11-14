@props([
    'id',
    'name',
    'label'=>null,
    'required'=>false
])
<div class="mb-4">
    @if($label)
    <label class="block text-gray-700" for="{{$id}}">{{$label}}</label>
    @endif
    <input
        id="{{$id}}"
        type="file"
        name="{{$name}}"
        class="w-full px-4 py-2 border rounded focus:outline-none @error($name) border-red-500 @enderror"
        @if($required)
            required
        @endif
    />
    @error($name)
    <div class="text-red-500 mt-2 test-sm">{{$message}}</div>
    @enderror
</div>
