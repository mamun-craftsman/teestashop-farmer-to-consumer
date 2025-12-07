@extends('layouts.home')

@section('content')
<div x-data="homePage" x-init="init()" class="mb-20">

    <!-- Premium Banner Slider (Amazon Style) -->
    <div class="relative w-full overflow-hidden bg-gray-900 mb-4" x-data="bannerSlider" x-init="startAutoplay()">
        <div class="relative h-48 sm:h-64 md:h-80 lg:h-96">
            <!-- Slides -->
            <template x-for="(banner, index) in banners" :key="index">
                <div x-show="currentSlide === index"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-full"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-full"
                     class="absolute inset-0">
                    <a :href="banner.link" class="block w-full h-full">
                        <img :src="banner.image" 
                             :alt="banner.title" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent">
                            <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 md:p-8">
                                <h2 class="text-white text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mb-2" x-text="banner.title"></h2>
                                <p class="text-white/90 text-sm sm:text-base md:text-lg mb-4" x-text="banner.description"></p>
                                <button class="bg-primary-green hover:bg-green-700 text-white px-4 sm:px-6 py-2 rounded-lg font-semibold text-sm sm:text-base transition">
                                    Shop Now
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
            </template>

            <!-- Previous Button (Desktop) -->
            <button @click="prevSlide()" 
                    class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white w-12 h-12 rounded-full items-center justify-center transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Next Button (Desktop) -->
            <button @click="nextSlide()" 
                    class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white w-12 h-12 rounded-full items-center justify-center transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Dots Navigation -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                <template x-for="(banner, index) in banners" :key="index">
                    <button @click="goToSlide(index)"
                            :class="currentSlide === index ? 'bg-white w-8' : 'bg-white/50 w-2'"
                            class="h-2 rounded-full transition-all duration-300">
                    </button>
                </template>
            </div>
        </div>

        <!-- Touch Swipe Area (Mobile) -->
        <div @touchstart="touchStart($event)" 
             @touchend="touchEnd($event)" 
             class="absolute inset-0 md:hidden">
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="mb-6 p-8 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-green-500"></div>
        <p class="mt-4 text-sm text-gray-600">Loading your personalized picks...</p>
    </div>

    <!-- For You Section -->
    <div x-show="!loading && data.show_for_you && data.for_you.length > 0" class="mb-8">
        <div class="bg-gradient-to-r from-green-50 to-blue-50 px-4 py-3 mb-4">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                </svg>
                <span x-show="isLoggedIn">Just For You</span>
                <span x-show="!isLoggedIn">Because You Viewed</span>
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 mt-1">
                <span x-show="isLoggedIn">Handpicked based on your preferences</span>
                <span x-show="!isLoggedIn">Products you might love</span>
            </p>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-1 sm:gap-2 lg:gap-3 p-1 sm:p-2 md:p-3 lg:p-4">
            <template x-for="product in data.for_you" :key="`foryou-${product.id}`">
                <div class="bg-white shadow hover:shadow-md transition transform cursor-pointer flex flex-col overflow-hidden rounded-lg">
                    <div class="relative overflow-hidden bg-gray-100">
                        <div x-show="!imageLoaded[product.id]" class="absolute inset-0 flex items-center justify-center">
                            <svg class="animate-spin h-6 w-6 text-primary-green" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </div>
                        <img 
                            :src="generateImageUrl(product.thumbnail_file?.file_path)" 
                            :alt="product.title"
                            @load="imageLoaded[product.id] = true" 
                            @click="viewProduct(product)"
                            class="w-full h-40 sm:h-48 md:h-60 object-cover transition-opacity duration-300" 
                            :class="{ 'opacity-0': !imageLoaded[product.id], 'opacity-100': imageLoaded[product.id] }"
                        >
                        <template x-if="product.special_badge">
                            <div class="absolute top-2 left-2 bg-primary-green text-white text-xs px-2 py-1 rounded-full shadow-lg">
                                <span x-text="product.special_badge"></span>
                            </div>
                        </template>
                    </div>
                    <div class="flex flex-col p-3">
                        <a :href="`/product/${product.slug}`" 
                           @click="trackView(product.id)"
                           class="text-xs sm:text-sm font-semibold text-dark-brown line-clamp-2 hover:text-primary-green transition" 
                           x-text="product.title">
                        </a>
                        <div class="flex justify-between items-center mt-2">
                            <div class="text-green-600 font-semibold text-xs sm:text-sm">
                                <span>৳</span><span x-text="getPrice(product)"></span>
                                <span class="text-gray-500 text-xs" x-text="'/' + getUnitName(product)"></span>
                            </div>
                            <div class="flex justify-center items-center p-1">
                                <button @click.stop="addToCart(product)" 
                                        class="bg-green-500 w-[40px] h-[40px] hover:bg-green-700 text-white p-2 rounded-full transition flex justify-center items-center shadow-md">
                                    <i class="fas fa-cart-plus text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Popular/Trending Section -->
    <div x-show="!loading && data.popular_location && data.popular_location.length > 0" class="mb-8">
        <div class="bg-gradient-to-r from-orange-50 to-red-50 px-4 py-3 mb-4">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                </svg>
                <span x-text="data.popular_location[0]?.location_label || 'Trending Products'"></span>
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 mt-1">Most viewed products right now</p>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-1 sm:gap-2 lg:gap-3 p-1 sm:p-2 md:p-3 lg:p-4">
            <template x-for="product in data.popular_location" :key="`popular-${product.id}`">
                <div class="bg-white shadow hover:shadow-md transition transform cursor-pointer flex flex-col overflow-hidden rounded-lg">
                    <div class="relative overflow-hidden bg-gray-100">
                        <div x-show="!imageLoaded[product.id]" class="absolute inset-0 flex items-center justify-center">
                            <svg class="animate-spin h-6 w-6 text-primary-green" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </div>
                        <img 
                            :src="generateImageUrl(product.thumbnail_file?.file_path)" 
                            :alt="product.title"
                            @load="imageLoaded[product.id] = true"
                            @click="viewProduct(product)"
                            class="w-full h-40 sm:h-48 md:h-60 object-cover transition-opacity duration-300" 
                            :class="{ 'opacity-0': !imageLoaded[product.id], 'opacity-100': imageLoaded[product.id] }"
                        >
                        <template x-if="product.special_badge">
                            <div class="absolute top-2 left-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-full shadow-lg">
                                <span x-text="product.special_badge"></span>
                            </div>
                        </template>
                        <template x-if="product.views_count > 10">
                            <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full flex items-center gap-1 shadow-lg">
                                🔥 <span x-text="product.views_count"></span>
                            </div>
                        </template>
                    </div>
                    <div class="flex flex-col p-3">
                        <a :href="`/product/${product.slug}`"
                           @click="trackView(product.id)"
                           class="text-xs sm:text-sm font-semibold text-dark-brown line-clamp-2 hover:text-primary-green transition" 
                           x-text="product.title">
                        </a>
                        <div class="flex justify-between items-center mt-2">
                            <div class="text-green-600 font-semibold text-xs sm:text-sm">
                                <span>৳</span><span x-text="getPrice(product)"></span>
                                <span class="text-gray-500 text-xs" x-text="'/' + getUnitName(product)"></span>
                            </div>
                            <div class="flex justify-center items-center p-1">
                                <button @click.stop="addToCart(product)" 
                                        class="bg-green-500 w-[40px] h-[40px] hover:bg-green-700 text-white p-2 rounded-full transition flex justify-center items-center shadow-md">
                                    <i class="fas fa-cart-plus text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Business Account Message -->
    <div x-show="!loading && data.is_business" class="bg-blue-50 border-l-4 border-blue-400 p-6 mx-2 my-6 rounded-lg shadow-sm">
        <div class="flex items-center">
            <svg class="w-8 h-8 text-blue-600 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-blue-800">Business Account Active</h3>
                <p class="text-sm text-blue-600 mt-1">Browse products to see your exclusive wholesale prices</p>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div x-show="!loading && !data.is_business && (!data.popular_location || data.popular_location.length === 0)" 
         class="flex flex-col items-center py-16 text-gray-400">
        <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <h3 class="mt-4 text-lg font-semibold text-gray-600">No Products Available</h3>
        <p class="text-sm text-gray-500 mt-2">Check back soon for exciting new products!</p>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    // Banner Slider Component
    Alpine.data('bannerSlider', () => ({
        currentSlide: 0,
        autoplayInterval: null,
        touchStartX: 0,
        touchEndX: 0,
        banners: [
            {
                image: 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=1200&h=600&fit=crop',
                title: 'Fresh Vegetables Daily',
                description: 'Farm-fresh produce delivered to your door',
                link: '/shop/sak-sbji-vegetabls'
            },
            {
                image: 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=1200&h=600&fit=crop',
                title: 'Organic Fruits',
                description: 'Handpicked premium quality fruits',
                link: '/shop/fruites-fl'
            },
            {
                image: 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?w=1200&h=600&fit=crop',
                title: 'Special Offers',
                description: 'Up to 30% off on selected items',
                link: '/shop'
            }
        ],
        
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.banners.length;
            this.resetAutoplay();
        },
        
        prevSlide() {
            this.currentSlide = (this.currentSlide - 1 + this.banners.length) % this.banners.length;
            this.resetAutoplay();
        },
        
        goToSlide(index) {
            this.currentSlide = index;
            this.resetAutoplay();
        },
        
        startAutoplay() {
            this.autoplayInterval = setInterval(() => {
                this.nextSlide();
            }, 5000);
        },
        
        resetAutoplay() {
            clearInterval(this.autoplayInterval);
            this.startAutoplay();
        },
        
        touchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        
        touchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            this.handleSwipe();
        },
        
        handleSwipe() {
            if (this.touchStartX - this.touchEndX > 50) {
                this.nextSlide();
            }
            if (this.touchEndX - this.touchStartX > 50) {
                this.prevSlide();
            }
        }
    }));

    // Homepage Component
    Alpine.data('homePage', () => ({
        data: {
            show_for_you: false,
            for_you: [],
            popular_location: [],
            is_business: false
        },
        isLoggedIn: {{ auth()->check() ? 'true' : 'false' }},
        userRole: '{{ auth()->user()->role ?? "consumer" }}',
        loading: true,
        imageLoaded: {},
        
        init() {
            this.load();
        },
        
        async load() {
            this.loading = true;
            
            try {
                const res = await fetch('/api/recommendations/homepage');
                
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }
                
                this.data = await res.json();
                
            } catch (error) {
                console.error('Error loading recommendations:', error);
            } finally {
                this.loading = false;
            }
        },
        
        generateImageUrl(path) {
            return path ? `${window.location.origin}/storage/${path.replace(/^\//, '')}` : '/icons/placeholder.png';
        },
        
        getPrice(product) {
            if (this.userRole === 'small_business') {
                return parseFloat(product.sbusiness_price || product.mrp_price);
            } else if (this.userRole === 'medium_business') {
                return parseFloat(product.mbusiness_price || product.mrp_price);
            }
            return parseFloat(product.mrp_price);
        },
        
        getUnitName(product) {
            if (this.userRole === 'small_business') {
                return product.sbusinessUnit?.name || product.mrpUnit?.name || 'unit';
            } else if (this.userRole === 'medium_business') {
                return product.mbusinessUnit?.name || product.mrpUnit?.name || 'unit';
            }
            return product.mrpUnit?.name || 'unit';
        },
        
        addToCart(product) {
            const cartProduct = {
                id: product.id,
                title: product.title,
                slug: product.slug,
                price: this.getPrice(product),
                unit_name: this.getUnitName(product),
                thumbnail_image: product.thumbnail_file?.file_path,
                special_badge: product.special_badge,
                store_manager_id: product.store_manager_id
            };
            this.$store.miniCart.addItem(cartProduct);
        },
        
        trackView(productId) {
            fetch('/api/recommendations/track-view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ product_id: productId })
            }).catch(err => console.error('Track failed:', err));
        },
        
        viewProduct(product) {
            this.trackView(product.id);
            window.location.href = `/product/${product.slug}`;
        }
    }));
});
</script>
@endpush
