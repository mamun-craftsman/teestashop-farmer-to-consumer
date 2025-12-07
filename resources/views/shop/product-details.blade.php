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
]) }})" class="min-h-screen bg-gradient-to-b from-gray-50 via-emerald-50/40 to-gray-50">

    <div class="max-w-6xl mx-auto px-3 sm:px-4 md:px-6 py-4 sm:py-6 space-y-6 pb-24 md:pb-10">

        <div class="flex items-center justify-between gap-3">
            <div class="truncate">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 truncate">{{ $product->title }}</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1 truncate">
                    {{ $product->category?->name }} 
                    @if($product->subcategory) › {{ $product->subcategory?->name }} @endif
                </p>
            </div>
            <div class="hidden md:flex items-center gap-2 text-xs text-gray-500">
                <span>Farmer:</span>
                <span class="font-medium text-gray-800">{{ $product->farmer?->user?->name ?? 'Verified Farmer' }}</span>
                <span class="mx-1 text-gray-300">|</span>
                <span>Store:</span>
                <span class="font-medium text-gray-800">{{ $product->store?->name ?? 'Official Store' }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-10 items-start">
            
            <div class="space-y-4">
                <div class="relative bg-white rounded-xl overflow-hidden shadow-md">
                    <img x-bind:src="product.thumbnail_image"
                         alt="{{ $product->title }}"
                         class="w-full h-[320px] sm:h-[380px] md:h-[440px] object-cover cursor-pointer"
                         x-on:click="openImage(product.thumbnail_image)">
                    @if ($product->special_badge)
                        <div class="absolute top-3 left-3 bg-primary-green text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                            {{ ucfirst($product->special_badge) }}
                        </div>
                    @endif
                </div>

                @if ($product->files->count() > 1)
                <div class="flex gap-2 overflow-x-auto scrollbar-hide">
                    <template x-for="(image, index) in product.gallery" :key="index">
                        <button type="button"
                            class="flex-none w-20 sm:w-24 h-20 sm:h-24 rounded-md overflow-hidden border-2"
                            :class="product.thumbnail_image === image.path ? 'border-primary-green' : 'border-transparent'"
                            x-on:click="product.thumbnail_image = image.path">
                            <img x-bind:src="image.path" class="w-full h-full object-cover" x-bind:alt="image.caption">
                        </button>
                    </template>
                </div>
                @endif
            </div>

            <div class="space-y-6 bg-white rounded-xl p-4 sm:p-6 shadow-md">
                <div class="flex items-baseline justify-between gap-4">
                    <div>
                        <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Price</div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl sm:text-4xl font-extrabold text-primary-green">৳{{ number_format($price) }}</span>
                            <span class="text-sm sm:text-base text-gray-600">/ {{ $unitName }}</span>
                        </div>
                    </div>
                    <div class="hidden sm:block text-right">
                        <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Origin</div>
                        <div class="text-sm font-medium text-gray-800">{{ ucfirst($product->origin) ?? 'Bangladesh' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
                    <div class="space-y-1">
                        <div class="text-xs text-gray-500">Category</div>
                        <div class="font-medium">{{ $product->category?->name ?? '-' }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs text-gray-500">Subcategory</div>
                        <div class="font-medium">{{ $product->subcategory?->name ?? '-' }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs text-gray-500">Farmer</div>
                        <div class="font-medium">{{ $product->farmer?->user?->name ?? 'Verified Farmer' }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs text-gray-500">Store</div>
                        <div class="font-medium">{{ $product->store?->name ?? 'Official Store' }}</div>
                    </div>
                </div>

                <div class="space-y-2 text-sm text-gray-700">
                    <p class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary-green"></span>
                        <span>Direct purchase from farmers, better prices for both sides.</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary-green"></span>
                        <span>Fresh stock, ideal for families and small businesses.</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary-green"></span>
                        <span>Secure checkout and customer support if you need help.</span>
                    </p>
                </div>

                <div class="hidden sm:flex flex-col sm:flex-row gap-3 pt-2">
                    <button @click="$store.miniCart.addItem(product)"
                            class="flex-1 bg-primary-green hover:bg-green-700 text-white font-semibold py-3 rounded-xl shadow-md text-sm sm:text-base flex items-center justify-center gap-2">
                        <i class="fas fa-shopping-bag text-sm"></i>
                        <span>Buy Now</span>
                    </button>
                    <button type="button"
                            class="sm:w-40 border border-gray-300 text-gray-800 font-medium py-3 rounded-xl text-sm sm:text-base flex items-center justify-center gap-2">
                        <i class="fas fa-phone-alt text-sm"></i>
                        <span>Call to Order</span>
                    </button>
                </div>

                <div class="bg-gray-50 rounded-xl p-3 text-xs sm:text-sm text-gray-600">
                    Placing your order here ensures fair payment to the farmer and transparent pricing for you.
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 sm:p-6 md:p-8 shadow-md mt-4">
            <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 mb-4">Product Details</h2>
            <div class="prose prose-sm sm:prose-base max-w-none text-gray-700 leading-relaxed">
                {!! $product->description ?: '<p class="text-gray-500 italic">No detailed description available for this product.</p>' !!}
            </div>
        </div>
    </div>

    <div x-show="fullscreenImage"
         x-transition.opacity
         class="fixed inset-0 z-50 bg-black/95 flex items-center justify-center"
         x-on:click.self="closeImage">
        <button @click="closeImage" class="absolute top-4 right-4 text-white/80 hover:text-white">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img x-bind:src="fullscreenImage" class="w-screen h-screen object-contain" alt="Fullscreen Image">
    </div>

    <div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-2xl p-3 z-40 flex md:hidden">
        <div class="max-w-6xl mx-auto flex items-center gap-3 w-full">
            <div class="flex-1">
                <div class="text-[11px] uppercase tracking-wide text-gray-500">Price</div>
                <div class="text-xl font-bold text-primary-green leading-tight">৳{{ number_format($price) }}</div>
                <div class="text-[11px] text-gray-500">per {{ $unitName }}</div>
            </div>
            <button @click="$store.miniCart.addItem(product)"
                    class="flex-1 bg-primary-green hover:bg-green-700 text-white font-semibold py-2.5 rounded-xl text-xs flex items-center justify-center gap-1.5">
                <i class="fas fa-shopping-bag text-xs"></i>
                <span>Buy Now</span>
            </button>
            <button type="button"
                    class="w-24 border border-gray-300 text-gray-800 font-medium py-2.5 rounded-xl text-xs flex items-center justify-center gap-1.5">
                <i class="fas fa-phone-alt text-xs"></i>
                <span>Call</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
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
            document.body.style.overflow = 'hidden';
            this.fullscreenImage = src;
        },
        closeImage() {
            this.fullscreenImage = null;
            document.body.style.overflow = '';
        }
    }));
});
</script>
<script>
console.log('Tracking view for product {{ $product->id }}');

fetch('/api/recommendations/track-view', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ product_id: {{ $product->id }} })
})
.then(res => res.json())
.then(data => console.log('Track response:', data))
.catch(err => console.error('Track error:', err));
</script>

@endpush
