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
    <label for="{{ $name }}" class="block text-[13px] font-semibold mb-[7px] @error($name) text-red-600 @else text-[#0a1f4d] @enderror">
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
            <div class="ml-[14px] flex-none w-[18px] h-[18px] @error($name) text-red-400 @else text-[#516391] @enderror">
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
            class="flex-1 bg-transparent border-none outline-none py-[13px] px-[14px] text-[14.5px] w-full @error($name) text-red-600 placeholder-red-300 @else text-[#0a1f4d] placeholder-[#9fb0d4] @enderror"
        >
    </div>

    <!-- Message d'erreur avec petite icône d'alerte -->
    @error($name)
    <p class="text-red-500 text-[12.5px] mt-1.5 font-medium flex items-center gap-1.5">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3.5 h-3.5 flex-none">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
        </svg>
        {{ $message }}
    </p>
    @enderror
</div>
