@extends('layouts.home')

@section('content')
<div x-data="shopPage" x-init="init()" class="mb-20">

    <!-- Top Category Navbar -->
<div 
x-show="!currentCategorySlug" 
class="bg-white shadow-sm overflow-x-auto whitespace-nowrap px-2 sm:px-3 py-2 flex gap-1 sm:gap-2 md:gap-3"
>
<template x-for="category in categories" :key="`cat-${category.id}`">
	<a :href="`/shop/${category.slug}`" 
		class="flex-shrink-0 px-3 py-1 rounded-full border text-sm"
		:class="{
			'bg-primary-green text-white border-green-500': currentCategorySlug === category.slug,
			'bg-gray-100 text-gray-700 hover:bg-green-600 hover:text-white': currentCategorySlug !== category.slug
		}"
		x-text="category.name">
	</a>
</template>
</div>

<!-- Subcategory Navbar -->
<div 
x-show="currentCategorySlug && subcategories.length > 0" 
class="bg-gray-50 overflow-x-auto whitespace-nowrap py-2 px-4 flex gap-3"
>
<template x-for="subcategory in subcategories" :key="`subcat-${subcategory.id}`">
	<a :href="`/shop/${currentCategorySlug}/${subcategory.slug}`"
		class="flex-shrink-0 px-3 py-1 rounded-full border text-xs sm:text-sm"
		:class="{
			'bg-primary-green text-white border-primary-green': currentSubcategorySlug === subcategory.slug,
			'bg-white text-gray-700 hover:bg-green-600 hover:text-white': currentSubcategorySlug !== subcategory.slug
		}"
		x-text="subcategory.name">
	</a>
</template>
</div>


    <!-- Sort + Only Local Store -->
    <div class="flex items-center justify-end gap-4 px-1 sm:px-2 lg:px-3 mt-4 mb-3 md:mb-0">
        
        <div class="relative" x-data="{ sortOpen: false }">
            <button @click="sortOpen = !sortOpen" class="flex items-center text-gray-600 hover:text-primary-green">
                <i class="fas fa-sort-amount-up-alt text-xl"></i>
            </button>

            <div x-show="sortOpen" @click.away="sortOpen = false" x-transition
                class="absolute -right-32 mt-1 w-40 bg-white border border-gray-200 rounded-md shadow-md z-50">
                <ul class="py-1 text-sm">
                    <li><button @click="sortProducts('low-high')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-[#5B3D2E]">Price Low to High</button></li>
                    <li><button @click="sortProducts('high-low')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-[#5B3D2E]">Price High to Low</button></li>
                </ul>
            </div>
        </div>

        <label class="flex items-center cursor-pointer text-sm select-none">
            <div class="relative">
                <input type="checkbox" x-model="onlyLocalStore" @change="fetchProducts(1)" class="sr-only">
                <div class="block w-10 h-6 bg-gray-300 rounded-full">
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition"></div>
                </div>
            </div>
            <span class="ml-1 text-gray-700">Only Local Store</span>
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
    </style>
    @endpush

    <!-- Product Grid -->
    <div x-show="!loading" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-1 sm:gap-2 lg:gap-3 p-1 sm:p-2 md:p-3 lg:p-4">

        <template x-for="product in products.data" :key="`product-${product.id}`">
            <div class="bg-white shadow hover:shadow-md transition transform cursor-pointer flex flex-col overflow-hidden">
				<div class="relative overflow-hidden bg-gray-100 rounded-t-lg">

					<!-- Image Placeholder Spinner -->
					<div x-show="!imageLoaded[product.id]" class="absolute inset-0 flex items-center justify-center">
						<svg class="animate-spin h-6 w-6 text-primary-green" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
							<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
							<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
						</svg>
					</div>
				
					<!-- Actual Product Image -->
					<img 
						:src="generateImageUrl(product.thumbnail_image)" 
						alt="Product Image" 
						@load="imageLoaded[product.id] = true" 
						class="w-full h-40 sm:h-48 md:h-60 object-cover transition-opacity duration-300" 
						:class="{ 'opacity-0': !imageLoaded[product.id], 'opacity-100': imageLoaded[product.id] }"
					>
				
					<!-- Special Badge -->
					<template x-if="product.special_badge">
						<div class="absolute top-2 left-2 bg-primary-green text-white text-xs px-2 py-1 rounded-full">
							<span x-text="product.special_badge"></span>
						</div>
					</template>
				</div>
				
                <div class="flex flex-col p-3">
                    <a :href="`/product/${product.slug}`" class="text-xs sm:text-sm font-semibold text-dark-brown  truncate underline-offset-1 underline" x-text="product.title"></a>
					<div class="flex justify-between items-center">

						<div class="text-green-600 font-semibold text-xs sm:text-sm" x-text="`৳${product.price} / ${product.unit_name || 'unit'}`"></div>
						<div class=" flex justify-center items-center p-1">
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

    <!-- No Data Message -->
    <div x-show="!loading && products.data.length === 0" class="flex flex-col items-center py-16 text-gray-400">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
				d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
		</svg>
        <p class="text-sm">No products found.</p>
    </div>
	<div x-show="products.data.length > 0 && !loading" class="flex justify-center mt-6">
		<template x-for="page in products.last_page" :key="page">
			<button @click="fetchProducts(page)"
				:class="{
					'bg-primary-green text-white': page === products.current_page,
					'bg-gray-200 text-gray-700 hover:bg-primary-green hover:text-white': page !== products
						.current_page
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
    // State
    categories: [], 
    subcategories: [], 
    products: { data: [] },
    onlyLocalStore: false, 
    sortBy: '',
    searchQuery: '{{ request()->query("search", "") }}',             
    isStoreMode: false,
    currentStoreName: '', 
    currentStoreId: '',
    currentCategorySlug: '', 
    currentSubcategorySlug: '',
    loading: false, 
    imageLoaded: {},

    init() {
      const seg2 = '{{ request()->segment(2) ?? "" }}';
      const seg3 = '{{ request()->segment(3) ?? "" }}';

      if (seg2 && seg3 && /^\d+$/.test(seg3)) {
        this.isStoreMode            = true;
        this.currentStoreName       = seg2;
        this.currentStoreId         = seg3;
        this.currentCategorySlug    = "";
        this.currentSubcategorySlug = "";
      } else {
        this.isStoreMode            = false;
        this.currentCategorySlug    = seg2;
        this.currentSubcategorySlug = seg3;
      }

      this.fetchCategories();
      if (!this.isStoreMode && this.currentCategorySlug) {
        this.fetchSubcategories();
      }
      this.fetchProducts(1);
    },

    generateImageUrl(path) {
      return path
        ? `${window.location.origin}/storage/${path.replace(/^\//, '')}`
        : '/icons/placeholder.png';
    },

    async fetchCategories() {
      try {
        const res = await fetch('/api/shop-categories');
        this.categories = (await res.json()).categories;
      } catch (e) { console.error(e) }
    },

    async fetchSubcategories() {
      if (!this.currentCategorySlug) return;
      try {
        const res = await fetch(`/api/shop-categories/${this.currentCategorySlug}/subcategories`);
        this.subcategories = (await res.json()).subcategories;
      } catch (e) { console.error(e) }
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
        sort_by:    this.sortBy,
        search:     this.searchQuery.trim()  
      });

      let url = '/api/products';
      if (this.isStoreMode) {
        url = `/api/products/store/${encodeURIComponent(this.currentStoreName)}/${this.currentStoreId}`;
        if (this.currentCategorySlug)    url += `/${this.currentCategorySlug}`;
        if (this.currentSubcategorySlug) url += `/${this.currentSubcategorySlug}`;
      } else if (this.currentCategorySlug && this.currentSubcategorySlug) {
        url = `/api/products/${this.currentCategorySlug}/${this.currentSubcategorySlug}`;
      } else if (this.currentCategorySlug) {
        url = `/api/products/${this.currentCategorySlug}`;
      }

      try {
        const res = await fetch(`${url}?${params.toString()}`);
        this.products = (await res.json()).products;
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




