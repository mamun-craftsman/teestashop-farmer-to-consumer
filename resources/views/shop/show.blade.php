@extends('layouts.home')

@section('content')
<div x-data="shopPage" x-init="init()" class="mb-20">

    <div x-show="!currentCategorySlug" class="bg-white shadow-sm py-2 px-2 sm:px-3 flex items-center gap-2">
        <button @click="scrollCategories('left')" x-show="showLeftArrow" class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-green-600 hover:text-white rounded-full transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        
        <div x-ref="categoryScroll" @scroll="checkScroll" class="flex-1 overflow-x-auto whitespace-nowrap flex gap-2 scrollbar-hide scroll-smooth">
            <template x-for="category in categories" :key="`cat-${category.id}`">
                <a :href="`/shop/${category.slug}`" 
                    class="flex-shrink-0 px-4 py-2 rounded-full border text-sm font-medium transition"
                    :class="{
                        'bg-primary-green text-white border-primary-green': currentCategorySlug === category.slug,
                        'bg-gray-100 text-gray-700 hover:bg-green-600 hover:text-white border-gray-300': currentCategorySlug !== category.slug
                    }"
                    x-text="category.name">
                </a>
            </template>
        </div>
        
        <button @click="scrollCategories('right')" x-show="showRightArrow" class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-gray-100 hover:bg-green-600 hover:text-white rounded-full transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    <div x-show="currentCategorySlug && subcategories.length > 0" class="bg-gray-50 py-2 px-2 sm:px-3 flex items-center gap-2">
        <button @click="scrollSubcategories('left')" x-show="showSubLeftArrow" class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-white hover:bg-green-600 hover:text-white rounded-full shadow transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        
        <div x-ref="subcategoryScroll" @scroll="checkSubScroll" class="flex-1 overflow-x-auto whitespace-nowrap flex gap-2 scrollbar-hide scroll-smooth">
            <template x-for="subcategory in subcategories" :key="`subcat-${subcategory.id}`">
                <a :href="`/shop/${currentCategorySlug}/${subcategory.slug}`"
                    class="flex-shrink-0 px-4 py-2 rounded-full border text-sm font-medium transition"
                    :class="{
                        'bg-primary-green text-white border-primary-green': currentSubcategorySlug === subcategory.slug,
                        'bg-white text-gray-700 hover:bg-green-600 hover:text-white border-gray-200': currentSubcategorySlug !== subcategory.slug
                    }"
                    x-text="subcategory.name">
                </a>
            </template>
        </div>
        
        <button @click="scrollSubcategories('right')" x-show="showSubRightArrow" class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-white hover:bg-green-600 hover:text-white rounded-full shadow transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    <div x-show="showingAllProducts" class="bg-blue-50 border-l-4 border-blue-400 p-3 mx-2 my-3">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-blue-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm text-blue-700">
                <span class="font-semibold">No shops in your area.</span> Showing products from all regions.
            </p>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 px-2 sm:px-3 mt-4 mb-3">
        <button @click="resetFilters" x-show="sortBy || onlyLocalStore" class="flex items-center gap-1 text-gray-600 hover:text-red-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span class="text-sm font-medium">Reset</span>
        </button>

        <div class="relative" x-data="{ sortOpen: false }">
            <button @click="sortOpen = !sortOpen" class="flex items-center gap-1 text-gray-600 hover:text-primary-green transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                </svg>
                <span class="text-sm font-medium">Sort</span>
            </button>

            <div x-show="sortOpen" @click.away="sortOpen = false" x-transition
                class="absolute right-0 mt-1 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                <ul class="py-1 text-sm">
                    <li><button @click="sortProducts('low-high')" class="w-full text-left px-4 py-2 hover:bg-green-600 hover:text-white transition">Price Low to High</button></li>
                    <li><button @click="sortProducts('high-low')" class="w-full text-left px-4 py-2 hover:bg-green-600 hover:text-white transition">Price High to Low</button></li>
                </ul>
            </div>
        </div>

        <label class="flex items-center cursor-pointer text-sm select-none">
            <div class="relative">
                <input type="checkbox" x-model="onlyLocalStore" @change="toggleLocalStore" class="sr-only">
                <div class="block w-10 h-6 bg-gray-300 rounded-full transition">
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition"></div>
                </div>
            </div>
            <span class="ml-2 text-gray-700 font-medium">Only Local</span>
        </label>
    </div>

    @push('styles')
    <style>
        input:checked + div {
            background-color: #10b981;
        }
        input:checked + div > .dot {
            transform: translateX(100%);
            background-color: white;
        }
        .dot {
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    @endpush

    <div x-show="!loading" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-1 sm:gap-2 lg:gap-3 p-1 sm:p-2 md:p-3 lg:p-4">
        <template x-for="product in products.data" :key="`product-${product.id}`">
            <div class="bg-white shadow hover:shadow-md transition transform cursor-pointer flex flex-col overflow-hidden">
                <div class="relative overflow-hidden bg-gray-100 rounded-t-lg">
                    <div x-show="!imageLoaded[product.id]" class="absolute inset-0 flex items-center justify-center">
                        <svg class="animate-spin h-6 w-6 text-primary-green" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            ircle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                    </div>
                    <img 
                        :src="generateImageUrl(product.thumbnail_image)" 
                        alt="Product Image" 
                        @load="imageLoaded[product.id] = true" 
                        class="w-full h-40 sm:h-48 md:h-60 object-cover transition-opacity duration-300" 
                        :class="{ 'opacity-0': !imageLoaded[product.id], 'opacity-100': imageLoaded[product.id] }"
                    >
                    <template x-if="product.special_badge">
                        <div class="absolute top-2 left-2 bg-primary-green text-white text-xs px-2 py-1 rounded-full">
                            <span x-text="product.special_badge"></span>
                        </div>
                    </template>
                </div>
                <div class="flex flex-col p-3">
                    <a :href="`/product/${product.slug}`" class="text-xs sm:text-sm font-semibold text-dark-brown truncate underline-offset-1 underline" x-text="product.title"></a>
                    <div class="flex justify-between items-center">
                        <div class="text-green-600 font-semibold text-xs sm:text-sm" x-text="`৳${product.price} / ${product.unit_name || 'unit'}`"></div>
                        <div class="flex justify-center items-center p-1">
                            <button @click="$store.miniCart.addItem(product)" class="bg-green-500 w-[40px] h-[40px] hover:bg-green-700 text-white p-2 rounded-full transition flex justify-center items-center">
                                <i class="fas fa-cart-plus text-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div x-show="loading" class="mb-6 p-8 text-center">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
        <p class="mt-2 text-sm text-gray-600">Loading products...</p>
    </div>

    <div x-show="!loading && products.data.length === 0" class="flex flex-col items-center py-16 text-gray-400">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-sm">No products found.</p>
    </div>

    <div x-show="products.data.length > 0 && !loading" class="flex justify-center mt-6">
        <template x-for="page in products.last_page" :key="page">
            <button @click="fetchProducts(page)"
                :class="{
                    'bg-primary-green text-white': page === products.current_page,
                    'bg-gray-200 text-gray-700 hover:bg-green-600 hover:text-white': page !== products.current_page
                }"
                class="mx-1 px-3 py-1 rounded text-sm">
                <span x-text="page"></span>
            </button>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('shopPage', () => ({
    categories: [], 
    subcategories: [], 
    products: { data: [] },
    onlyLocalStore: localStorage.getItem('onlyLocalStore') === 'true', 
    sortBy: '',
    searchQuery: '{{ request()->query("search", "") }}',             
    isStoreMode: false,
    currentStoreName: '', 
    currentStoreId: '',
    currentCategorySlug: '', 
    currentSubcategorySlug: '',
    loading: false, 
    imageLoaded: {},
    showingAllProducts: false,
    showLeftArrow: false,
    showRightArrow: false,
    showSubLeftArrow: false,
    showSubRightArrow: false,
    categoriesFetched: false,

    init() {
      const seg2 = '{{ request()->segment(2) ?? "" }}';
      const seg3 = '{{ request()->segment(3) ?? "" }}';

      if (seg2 && seg3 && /^\d+$/.test(seg3)) {
        this.isStoreMode = true;
        this.currentStoreName = seg2;
        this.currentStoreId = seg3;
        this.currentCategorySlug = "";
        this.currentSubcategorySlug = "";
      } else {
        this.isStoreMode = false;
        this.currentCategorySlug = seg2;
        this.currentSubcategorySlug = seg3;
      }

      this.fetchCategories();
      if (!this.isStoreMode && this.currentCategorySlug) {
        this.fetchSubcategories();
      }
    },

    generateImageUrl(path) {
      return path ? `${window.location.origin}/storage/${path.replace(/^\//, '')}` : '/icons/placeholder.png';
    },

    async fetchCategories() {
      if (this.categoriesFetched) return;
      try {
        const res = await fetch('/api/shop-categories');
        const data = await res.json();
        this.categories = data.categories;
        this.categoriesFetched = true;
        this.$nextTick(() => this.checkScroll());
        this.fetchProducts(1);
      } catch (e) { 
        console.error(e);
        this.fetchProducts(1);
      }
    },

    async fetchSubcategories() {
      if (!this.currentCategorySlug) return;
      try {
        const res = await fetch(`/api/shop-categories/${this.currentCategorySlug}/subcategories`);
        const data = await res.json();
        this.subcategories = data.subcategories;
        this.$nextTick(() => this.checkSubScroll());
      } catch (e) { console.error(e) }
    },

    scrollCategories(direction) {
      const container = this.$refs.categoryScroll;
      const scrollAmount = 200;
      container.scrollLeft += direction === 'left' ? -scrollAmount : scrollAmount;
    },

    scrollSubcategories(direction) {
      const container = this.$refs.subcategoryScroll;
      const scrollAmount = 200;
      container.scrollLeft += direction === 'left' ? -scrollAmount : scrollAmount;
    },

    checkScroll() {
      const container = this.$refs.categoryScroll;
      if (!container) return;
      this.showLeftArrow = container.scrollLeft > 0;
      this.showRightArrow = container.scrollLeft < (container.scrollWidth - container.clientWidth - 5);
    },

    checkSubScroll() {
      const container = this.$refs.subcategoryScroll;
      if (!container) return;
      this.showSubLeftArrow = container.scrollLeft > 0;
      this.showSubRightArrow = container.scrollLeft < (container.scrollWidth - container.clientWidth - 5);
    },

    toggleLocalStore() {
      localStorage.setItem('onlyLocalStore', this.onlyLocalStore);
      this.fetchProducts(1);
    },

    resetFilters() {
      this.sortBy = '';
      this.onlyLocalStore = false;
      localStorage.setItem('onlyLocalStore', 'false');
      this.fetchProducts(1);
    },

    async sortProducts(order) {
      this.sortBy = order;
      await this.fetchProducts(1);
    },

    async fetchProducts(page = 1) {
      this.loading = true;
      const params = new URLSearchParams({
        page,
        only_local: this.onlyLocalStore ? 1 : 0,
        sort_by: this.sortBy,
        search: this.searchQuery.trim()  
      });

      let url = '/api/products';
      if (this.isStoreMode) {
        url = `/api/products/store/${encodeURIComponent(this.currentStoreName)}/${this.currentStoreId}`;
        if (this.currentCategorySlug) url += `/${this.currentCategorySlug}`;
        if (this.currentSubcategorySlug) url += `/${this.currentSubcategorySlug}`;
      } else if (this.currentCategorySlug && this.currentSubcategorySlug) {
        url = `/api/products/${this.currentCategorySlug}/${this.currentSubcategorySlug}`;
      } else if (this.currentCategorySlug) {
        url = `/api/products/${this.currentCategorySlug}`;
      }

      try {
        const res = await fetch(`${url}?${params.toString()}`);
        const data = await res.json();
        this.products = data.products;
        this.showingAllProducts = data.showing_all_products || false;
      } catch (e) {
        console.error(e);
      } finally {
        this.loading = false;
      }
    }
  }));
});
</script>
@endpush
