
@extends('layouts.home')
@php
    $role = Auth::user()?->role;
    
    $price = $product->mrp_price;
    $unitId = $product->mrp_unit;

    if ($role == 'small_business' && $product->sbusiness_price) {
        $price = $product->sbusiness_price;
        $unitId = $product->sbusiness_unit;
    } elseif ($role == 'medium_business' && $product->mbusiness_price) {
        $price = $product->mbusiness_price;
        $unitId = $product->mbusiness_unit;
    }

    $unitName = optional(\App\Models\Unit::find($unitId))->name ?? 'unit';
@endphp

@section('content')
<div x-data="productPage({{ json_encode([
    'id' => $product->id,
    'title' => $product->title,
    'slug' => $product->slug,
    'price' => $price,
    'unit_name' => $unitName ?? 'unit',
    'thumbnail_image' => $product->thumbnailFile?->file_path ? asset('storage/' . $product->thumbnailFile->file_path) : asset('icons/placeholder.png'),
    'gallery' => $product->files->where('is_thumbnail', 0)->map(fn($file) => [
        'path' => asset('storage/' . $file->file_path),
        'caption' => $file->caption
    ])->values()->toArray()
]) }})"
class="max-w-7xl mx-auto p-2 sm:p-4 md:p-6 bg-beige-100 text-brown-800 min-h-screen font-sans relative">

    <!-- Main Product Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-3 md:gap-4">
        <!-- Thumbnail -->
        <div class="relative">
            <img x-bind:src="product.thumbnail_image"
                 alt="{{ $product->title }}"
                 class="w-full rounded-xl shadow-lg object-cover h-[250px] sm:h-[300px] md:h-[350px]"
                 x-on:click="openImage(product.thumbnail_image)">
            @if ($product->special_badge)
                <div class="absolute top-2 left-2 bg-gradient-to-r from-green-500 to-teal-500 text-white text-xs px-3 py-1 rounded-full shadow-md">
                    {{ ucfirst($product->special_badge) }}
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="flex flex-col space-y-2 sm:space-y-3">
            <h1 class="text-lg sm:text-xl md:text-2xl font-extrabold tracking-tight text-brown-800">{{ $product->title }}</h1>

            <div class="text-green-600 font-bold text-xl sm:text-2xl">
                ৳{{ number_format($price) }} / {{ $unitName ?? 'unit' }}
            </div>

            <div class="text-sm text-brown-600">
                Origin: <span class="font-semibold">{{ ucfirst($product->origin) ?? 'Unknown' }}</span>
            </div>

            <div class="text-sm text-brown-600">
                Category: <span class="font-semibold">{{ $product->category?->name ?? '-' }}</span> / 
                Subcategory: <span class="font-semibold">{{ $product->subcategory?->name ?? '-' }}</span>
            </div>

            <div class="text-sm text-brown-600">
                Farmer: <span class="font-semibold">{{ $product->farmer?->user?->name ?? 'N/A' }}</span> / 
                Store: <span class="font-semibold">{{ $product->store?->name ?? 'N/A' }}</span>
            </div>

            <div class="mt-2 text-brown-700 leading-relaxed text-sm">
                {!! $product->description !!}
            </div>
        </div>
    </div>

    <!-- Gallery Section (Swipeable Carousel) -->
    @if ($product->files->count() > 1)
    <div class="mt-4 sm:mt-6">
        <h2 class="text-lg font-bold mb-2 text-brown-800">Gallery</h2>
        <div x-ref="gallery" class="flex gap-2 overflow-x-auto snap-x snap-mandatory pb-2">
            <template x-for="(image, index) in product.gallery" :key="index">
                <div class="flex-none w-40 sm:w-48 snap-center">
                    <img x-bind:src="image.path"
                         class="w-full h-32 sm:h-40 rounded-lg object-cover shadow-md"
                         x-bind:alt="image.caption"
                         x-on:click="openImage(image.path)">
                    <span class="text-brown-500 italic text-xs mt-1 block text-center" x-text="image.caption"></span>
                </div>
            </template>
        </div>
    </div>
    @endif

    <!-- Fixed Action Button -->
    <div class="fixed bottom-4 right-4 z-50">
        <button @click="$store.miniCart.addItem(product)"
                class="flex items-center gap-2 bg-gradient-to-r from-green-500 to-teal-500 hover:from-green-600 hover:to-teal-600 text-white font-bold py-3 px-6 rounded-full shadow-2xl transform hover:scale-105 transition-all duration-300">
            <i class="fas fa-cart-plus text-lg"></i>
            <span class="tracking-wide">Add to Cart</span>
        </button>
    </div>

    <!-- Fullscreen Image Viewer -->
    <div x-show="fullscreenImage"
         x-transition
         class="fixed inset-0 bg-beige-100 bg-opacity-90 z-50 flex items-center justify-center"
         x-on:click="fullscreenImage = null">
        <img x-bind:src="fullscreenImage" class="max-w-full max-h-full object-contain" alt="Fullscreen Image">
    </div>

   

</div>
@endsection

@push('styles')
<style>
    [x-ref="gallery"]::-webkit-scrollbar {
        height: 6px;
    }
    [x-ref="gallery"]::-webkit-scrollbar-thumb {
        background: rgba(139, 69, 19, 0.3);
        border-radius: 3px;
    }
    [x-ref="gallery"]::-webkit-scrollbar-track {
        background: transparent;
    }

    [x-ref="gallery"] {
        -webkit-overflow-scrolling: touch;
        scroll-behavior: smooth;
    }

   
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('productPage', (productData) => ({
        product: productData,
        fullscreenImage: null,

        openImage(src) {
            this.fullscreenImage = src;
        }
    }));
});
</script>
@endpush
