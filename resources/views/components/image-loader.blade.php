@props([
    'src',
    'alt' => '',
    'class' => 'w-full h-auto object-cover rounded',
    'wrapperClass' => 'relative w-10 h-10'
])

<div x-data="{ loaded: false }" class="{{ $wrapperClass }}">
    <!-- Loader -->
    <div x-show="!loaded" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
        <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
    </div>

    <!-- Real Image -->
    <img
        @load="loaded = true"
        loading="lazy"
        src="{{ $src }}"
        
        alt="{{ $alt }}"
        class="{{ $class }} transition-opacity duration-300"
        :class="{ 'opacity-0': !loaded, 'opacity-100': loaded }"
    >
</div>
