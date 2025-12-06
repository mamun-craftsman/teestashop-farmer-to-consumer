@extends('layouts.farmer')

@section('content')
    <div x-data="myProductList({{ auth()->user()->farmer->id ?? 0 }})" class="p-1 md:p-2 lg:p-4 mb-14">
        <h2 class="text-xl font-bold text-dark-brown mb-4">🧺 My Products</h2>

        <!-- Filter and Search -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-2">
            <select x-model="stageFilter" @change="fetchProducts()" class="border p-2 w-full md:w-auto">
                <option value="all">All</option>
                <option value="waiting_for_collection">Waiting</option>
                <option value="collected_by_agent">Collected</option>
                <option value="no_demand">Can't take now</option>
            </select>

            <input type="text" x-model="searchTerm" @input.debounce.500="fetchProducts()"
                placeholder="Search subcategory..." class="border p-2 rounded w-full md:w-1/3">
        </div>

        <!-- Loading -->
        <div x-show="loading" class="text-center text-gray-500 py-4 text-sm">Loading...</div>

        <!-- No Records -->
        <div x-show="!loading && products.length === 0" class="text-center text-gray-500 py-4 text-sm">No product found.
        </div>

        <!-- Product List -->
        <div x-show="!loading && products.length > 0" class="space-y-1 md:space-y-2">
            <template x-for="product in products" :key="product.id">
                <div
                    :class="[
                        'p-1 sm:p-2 md:p-4 shadow flex justify-between items-start',
                        product.stage == 'no_demand' ? 'bg-red-200' :
                        product.stage == 'collected_by_agent' ? 'bg-green-100' :
                        product.stage == 'waiting_for_collection' ? 'bg-yellow-100' :
                        'bg-white'
                    ]">
                    <div class="flex gap-1 md:gap-4 items-start">
                        <img :src="product.thumbnail_image" alt="Product" class="w-20 object-cover rounded border"
                            style="aspect-ratio:2/3">
                        <div>
                            <div class="font-semibold text-sm sm:text-base" x-text="product.subcategory_name"></div>
                            <div class="text-xs sm:text-sm text-gray-600">📦 Stage: <span x-text="product.stage"></span>
                            </div>
                            <div class="text-xs sm:text-sm text-gray-600">🌱 Handover: <span
                                    x-text="product.harvest_date"></span></div>
                            <div class="text-xs sm:text-sm text-gray-600">🕒 Uploaded: <span
                                    x-text="product.created_at"></span></div>
                            <div class="text-xs sm:text-sm text-gray-700 font-medium mt-1">
                                💰 <span x-text="product.farmer_price"></span> / <span x-text="product.farmer_unit"></span>
                            </div>
                        </div>
                    </div>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-xl"><i class="fas fa-ellipsis-h"></i></button>
                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 -top-7 bg-white shadow rounded w-32 z-50 text-sm border">
                            <button @click="deleteProduct(product.id)"
                                class="block w-full px-4 py-2 hover:bg-red-50 text-left text-red-600">Delete</button>
                        </div>
                    </div>
                </div>
            </template>

            <div class="mt-4" x-show="paginationLinks">
                <div x-html="paginationLinks"></div>
            </div>
        </div>

    </div>

    <script>
        function myProductList(farmerId) {
            return {
                products: [],
                loading: false,
                paginationLinks: '',
                stageFilter: 'all',
                searchTerm: '',

                init() {
                    this.fetchProducts();
                },

                fetchProducts(url = null) {
                    this.loading = true;
                    let fetchUrl = url ||
                        `/farmer/products/${farmerId}?stage=${this.stageFilter}&search=${this.searchTerm}`;
                    fetch(fetchUrl)
                        .then(res => res.json())
                        .then(data => {
                            this.products = data.data;
                            this.renderPagination(data);
                            this.loading = false;
                        });
                },

                renderPagination(data) {
                    let html = '';
                    (data.links || []).forEach(link => {
                        if (link.url) {
                            html +=
                                `<a href='#' @click.prevent=\"fetchProducts('${link.url}')\" class='mx-1 px-3 py-1 border rounded ${link.active ? 'bg-green-200' : ''}'>${link.label}</a>`;
                        }
                    });
                    this.paginationLinks = html;
                },

                deleteProduct(id) {
                    Swal.fire({
                        title: 'Delete Product?',
                        text: 'This action cannot be undone!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                    }).then(result => {
                        if (result.isConfirmed) {
                            fetch(`/product/delete/farmer/${id}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        this.fetchProducts(); // Refresh product list
                                        Swal.fire({
                                            toast: true,
                                            position: 'top-end',
                                            icon: 'success',
                                            title: data.message || 'Product deleted successfully',
                                            showConfirmButton: false,
                                            timer: 3000,
                                            timerProgressBar: true
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: data.message || 'Failed to delete the product.'
                                        });
                                    }
                                })
                                .catch(() => {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something went wrong. Please try again.'
                                    });
                                });
                        }
                    });
                }

            }
        }
    </script>
@endsection
