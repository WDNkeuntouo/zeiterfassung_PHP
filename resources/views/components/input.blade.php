@props([
    'name',
    'type' => 'text',
    'label' => '',
    'placeholder' => '',
    'icon' => null,
    'message' => null,
    'value' => '',
])

<div class="mb-4">
    <!-- Label (Devient rouge s'il y a une erreur) -->
    <label for="{{ $name }}" class="block text-[13px] font-semibold mb-1.75 @error($name) text-red-600 @else text-[#0a1f4d] @enderror">
        {{ $label }}
    </label>

    <!-- Input Wrapper (Bordure et fond changent en cas d'erreur) -->
    <div class="relative flex items-center border-[1.5px] rounded-[13px] transition-all duration-[0.18s]
        @error($name)
            border-red-500 bg-[#fef2f2] focus-within:ring-4 focus-within:ring-red-100
        @else
            bg-[#f1f6ff] border-[#e4ebf7] focus-within:border-blue-400 focus-within:bg-white focus-within:ring-4 focus-within:ring-[#e3edff]
        @enderror">

        <!-- Icon Slot (Devient rouge clair s'il y a une erreur) -->
        @if($icon)
            <div class="ml-3.5 flex-none w-4.5 h-4.5 @error($name) text-red-400 @else text-[#516391] @enderror">
                {{ $icon }}
            </div>
        @endif

        <!-- Input Field -->
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            value="{{ old($name, $value) }}"
            {{ $attributes->merge(['id' => $name]) }}
            class="flex-1 bg-transparent border-none outline-none py-3.25 px-3.5 text-[14.5px] w-full
            @error($name)
            text-red-600 placeholder-red-300
            @else
            text-[#0a1f4d] placeholder-[#9fb0d4]
            @enderror"
        >
    </div>

    <!-- Message d'erreur avec petite icône d'alerte -->
    @error($name)
    <x-error/>
    @enderror
</div>
