
{{--<div class="p-4 flex-1">--}}
{{--    <label for="@yield('selector')" class="block text-gray-600">@yield('labelName')</label>--}}
{{--    <input type="@yield('inputType')" id="@yield('inputId')" class="border shadow-inner py-2 px-3 text-gray-700 w-2xl focus:shadow-outline">--}}
{{--</div>--}}
@props(['label', 'valeur' => '', 'name', 'type' => 'text'])

<div class="mb-4">
    <label for="{{ $name }}" class="block text-sl font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{$valeur}}"
    {{ $attributes->merge(['class' => 'border shadow-inner py-2 px-3 text-gray-700 w-full focus:shadow-outline']) }}
    >
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
