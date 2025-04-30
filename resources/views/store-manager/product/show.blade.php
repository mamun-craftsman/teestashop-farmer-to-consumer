@extends('layouts.store-manager')

@section('content')
    <div x-data="productManager" x-init="init()" class="mb-16">
        <!-- Search and Filter Section -->
        <div class="mb-2 sm:mb-3 md:mb-4 bg-white p-1 rounded-lg shadow sm:p-4">
            <div class="flex flex-col gap-1 sm:gap-2 sm:flex-row md:gap-4">
                <!-- Search Input -->
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700">Search Products</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input x-model="search" @input.debounce.500ms="fetchProducts" type="text" id="search"
                            class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-3 pr-10 py-2 text-sm border-gray-300 rounded-md"
                            placeholder="Search by title...">
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-auto">
                    <label for="status" class="block text-sm font-medium text-gray-700 text-left">Status</label>
                    <select x-model="status" @change="fetchProducts" id="status"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-sm border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 rounded-md">
                        <option value="">All Statuses</option>
                        <option value="published">Published</option>
                        <option value="pending">Pending</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>

                <!-- Stage Filter -->
                <div class="w-full sm:w-auto">
                    <label for="stage" class="block text-sm font-medium text-gray-700 text-left">Stage</label>
                    <select x-model="stage" @change="fetchProducts" id="stage"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-sm border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 rounded-md">
                        <option value="">All Stages</option>
                        <option value="shipped_to_store">Shipped to Store</option>
                        <option value="collected_by_store_manager">Collected by Store Manager</option>
                        <option value="ready_to_sell">Ready to Sell</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="mb-6 p-8 text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
            <p class="mt-2 text-sm text-gray-600">Loading products...</p>
        </div>

        <!-- Products List Section -->
        <div x-show="!loading" class="p-1 rounded-lg sm:p-4">
            <div class="space-y-1 sm:space-y-2">
                <template x-for="product in products" :key="product.id">
                    <div
                        class="flex sm:flex-row items-center justify-between bg-gray-50 p-1 rounded-lg shadow-sm sm:p-4">
                        <!-- Product Info -->
                        <div class="flex items-center min-w-0 sm:flex-1">
                            <div class="flex-shrink-0 h-12 w-12 sm:h-16 sm:w-16">
                                <template x-if="product.image">
                                    <img :src="generateImageUrl(product.image)"
                                        class="h-12 w-12 rounded-lg object-cover sm:h-16 sm:w-16">
                                </template>
                                <template x-if="!product.image">
                                    <div
                                        class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center sm:h-16 sm:w-16">
                                        <svg class="h-6 w-6 text-gray-400 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                </template>
                            </div>
                            <div class="ml-3 min-w-0 sm:ml-4">
                                <div class="text-xs sm:text-sm font-medium text-gray-900 truncate" x-text="product.title"></div>
                                <div class="text-sm text-gray-500" x-text="product.subcategory_name"></div>
                                <div class="text-sm text-gray-500" x-text="product.formatted_price"></div>
                            </div>
                        </div>

                        <!-- Actions Menu (3 dots) -->
                        <div class="relative mt-3 sm:mt-0 sm:ml-4" x-data="{ openMenu: false }">
                            <button @click="openMenu = !openMenu"
                                class="p-1 rounded-full hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z" />
                                </svg>
                            </button>
                            <div x-show="openMenu" @click.away="openMenu = false"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 -top-32 w-32 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                                <ul class="py-1">
                                    <li>
                                        <button @click="updateProductStage(product.id, 'collected_by_store_manager')"
                                            class="text-gray-700 block px-2 py-1 text-sm w-full text-left hover:bg-gray-100">
                                            Collect
                                        </button>
                                    </li>
                                    <li>
                                        <button @click="updateProductStatus(product.id, 'published')"
                                            class="text-gray-700 block px-2 py-1 text-sm w-full text-left hover:bg-gray-100">Publish</button>
                                    </li>
                                    <li>
                                        <button @click="updateProductStatus(product.id, 'suspended')"
                                            class="text-gray-700 block px-2 py-1 text-sm w-full text-left hover:bg-gray-100">Suspend</button>
                                    </li>
                                    <li>
                                        <a :href="`/store_manager/products/${product.id}/edit`"
                                            class="text-indigo-600 block px-2 py-1 text-sm w-full text-left hover:bg-gray-100">Edit</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- No products found message -->
                <div x-show="products.length == 0 && !loading" class="text-center p-4">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter criteria</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('productManager', () => ({
                products: {},
                loading: true,
                search: '',
                status: '',
                stage: '',

                init() {
                    this.fetchProducts();
                },

                // Function to generate image URL
                generateImageUrl(path) {
                    return `${window.location.origin}/storage/${path.replace(/^\//, '')}`;
                },

                // Fetch products from the backend
                async fetchProducts() {
                    this.loading = true;
                    try {
                        const params = new URLSearchParams({
                            search: this.search,
                            status: this.status,
                            stage: this.stage,
                            per_page: 15
                        });

                        const apiUrl =
                            `/store-manager/{{ $storeManagerId }}/products?${params.toString()}`;

                        const response = await fetch(apiUrl);
                        const data = await response.json();

                        if (data.success) {
                            this.products = data.products;
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Failed to fetch products'
                            });
                        }
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred'
                        });
                        console.error(error);
                    } finally {
                        this.loading = false;
                    }
                },
                async updateProductStage(productId, stage) {
                    this.loading = true;
                    try {
                        const response = await fetch(
                            `/store-manager/{{ $storeManagerId }}/products/${productId}/stage/${stage}`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                }
                            });

                        const data = await response.json();

                        if (data.success) {
                            Swal.fire(
                                'Success!',
                                `Product stage updated to "${stage.replace(/_/g, ' ')}".`,
                                'success'
                            );
                            this.fetchProducts(); // refresh product list
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Failed to update product stage'
                            });
                        }
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred'
                        });
                        console.error(error);
                    } finally {
                        this.loading = false;
                    }
                },

                // Unified function to update product status (publish or suspend)
                async updateProductStatus(productId, status) {
                    this.loading = true;
                    try {
                        const response = await fetch(`/products/{{$storeManagerId}}/${productId}/${status}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                status
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            Swal.fire(
                                'Success!',
                                `Product has been ${status}.`,
                                'success'
                            );
                            this.fetchProducts();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Failed to update product status'
                            });
                        }
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred'
                        });
                        console.error(error);
                    } finally {
                        this.loading = false;
                    }
                }
            }));
        });
    </script>
@endpush
