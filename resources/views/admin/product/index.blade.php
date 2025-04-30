@extends('layouts.admin')

@section('content')
    <div x-data="adminProductManager" x-init="init()" class="space-y-6 mb-20">

        <!-- Search and Filters -->
        <div class="bg-white p-1 md:p-2 lg:p-4 rounded-lg shadow flex flex-col md:flex-row sm:items-center sm:justify-between gap-1 md:gap-2 lg:gap-4 overflow-hidden">

            <!-- Search Bar with Dropdown -->
            <div class="flex w-full sm:w-3/4">
                <div class="relative w-full max-w-[500px]">
                    <input x-model="search" @input.debounce.500ms="fetchProducts" type="text" placeholder="Search..."
                        class="block w-full pl-10 pr-3 py-2 border-gray-300 rounded-l-md focus:ring-primary-green focus:border-primary-green">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </div>
					<div class="w-[200px] absolute -right-22 top-2">
						<select x-model="searchBy" @change="fetchProducts"
							class=" py-1 text-xs text-dark-brown">
							<option value="title">Title</option>
							<option value="farmer">Farmer</option>
							<option value="agent">Agent</option>
							<option value="store_manager">Store Manager</option>
							<option value="store">Store</option>
						</select>
					</div>
                </div>
            </div>

            <!-- Stage and Status Filters -->
            <div class="flex flex-col sm:flex-row gap-1 w-full sm:w-auto">
                <select x-model="stage" @change="fetchProducts"
                    class="border border-gray-300 focus:ring-primary-green focus:border-primary-green py-2">
                    <option value="">All Stages</option>
                    <option value="shipped_to_store">Shipped to Store</option>
                    <option value="collected_by_store_manager">Collected by Store Manager</option>
                    <option value="ready_to_sell">Ready to Sell</option>
                </select>
                <select x-model="status" @change="fetchProducts"
                    class="border border-gray-300 focus:ring-primary-green focus:border-primary-green py-2">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="published">Published</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>

        </div>

		<div x-show="loading" class="mb-6 p-8 text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
            <p class="mt-2 text-sm text-gray-600">Loading products...</p>
        </div>

        <!-- Product Table -->
        <div x-show="!loading" class="overflow-x-auto bg-white p-4 rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thumbnail
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Farmer
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agent
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Store
                            Manager</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stage
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Origin
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Store
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Featured
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="product in products.data" :key="product.id">
                        <tr>
                            <td class="px-3 py-2 text-sm" x-text="product.id"></td>
                            <td class="px-3 py-2">
                                <div x-data="{ loaded: false }" class="relative w-10 h-10">
									<div x-show="!loaded" class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
										<svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
											<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
											<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
										</svg>
									</div>
								
									<img 
										:src="generateImageUrl(product.files?.[0]?.file_path)"
										@load="loaded = true"
										loading="lazy"
										class="h-10 w-10 object-cover rounded transition-opacity duration-500"
										:class="{ 'opacity-0': !loaded, 'opacity-100': loaded }"
									>
								</div>								
								
                            </td>
                            <td class="px-3 py-2 text-sm truncate" x-text="product.title"></td>
                            <td class="px-3 py-2 text-sm truncate" x-text="product.farmer?.user?.username || '-' "></td>
                            <td class="px-3 py-2 text-sm truncate" x-text="product.agent?.user?.username || '-' "></td>
                            <td class="px-3 py-2 text-sm truncate" x-text="product.store_manager?.user?.username || '-' "></td>
                            <td class="px-3 py-2 text-sm" x-text="product.stage"></td>
                            <td class="px-3 py-2 text-sm" x-text="product.origin || '-' "></td>
                            <td class="px-3 py-2 text-sm" x-text="product.store?.name || '-' "></td>
                            <td class="px-3 py-2 text-sm">
                                <span x-text="product.featured ? 'True' : 'False'"></span>
                            </td>
                            <td class="px-3 py-2 text-sm">
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="text-gray-500 hover:text-primary-green">
										<i class="fas fa-ellipsis-h text-lg font-bold"></i>
                                    </button>
                                    <div x-show="open" @click.away="open = false"
                                        class="absolute right-0 top-3 w-32 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                                        <ul class="py-1">
                                            <li><a :href="`/admin/products/${product.id}/edit`"
                                                    class="block px-4 py-2 text-sm hover:bg-gray-100">Edit</a></li>
                                            <li><button @click="publishProduct(product.id)"
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">Publish</button>
                                            </li>
                                            <li><button @click="suspendProduct(product.id)"
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">Suspend</button>
                                            </li>
                                            <li><button @click="deleteProduct(product.id)"
                                                    class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 text-red-500">Delete</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <!-- Pagination -->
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


            <div x-show="products.data.length === 0 && !loading"
                class="flex flex-col items-center justify-center text-center p-10 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
				</svg>
                <p class="text-lg font-semibold">No products matched based on your filter or search.</p>
                <p class="text-sm mt-1">Refresh the page or adjust your filters and try again.</p>
            </div>


        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('adminProductManager', () => ({
                products: {
                    data: []
                },
                loading: false,
                search: '',
                searchBy: 'title',
                stage: '',
                status: '',

                init() {
                    this.fetchProducts();
                },

                generateImageUrl(path) {
                    if (!path) return '/images/placeholder.png';
                    return `${window.location.origin}/storage/${path.replace(/^\//, '')}`;
                },

                async fetchProducts(page = 1) {
                    this.loading = true;
                    try {
                        const params = new URLSearchParams({
                            search: this.search,
                            search_by: this.searchBy,
                            stage: this.stage,
                            status: this.status,
                            per_page: 10,
                            page: page
                        });
                        const response = await fetch(`/admin/products?${params.toString()}`);
                        const data = await response.json();
                        if (data.success) {
                            this.products = data.products;
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Failed to fetch products.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async publishProduct(productId) {
                    try {
                        await this.updateStatus(productId, 'published');
                    } catch (error) {
                        console.error(error);
                    }
                },

                async suspendProduct(productId) {
                    try {
                        await this.updateStatus(productId, 'suspended');
                    } catch (error) {
                        console.error(error);
                    }
                },

                async updateStatus(productId, status) {
                    try {
                        const response = await fetch(`/admin/products/${productId}/status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status
                            })
                        });
                        const data = await response.json();
                        if (data.success) {
                            Swal.fire('Success', 'Status updated.', 'success');
                            this.fetchProducts();
                        } else {
                            Swal.fire('Error', data.message || 'Failed to update.', 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Unexpected error.', 'error');
                    }
                },

                async deleteProduct(productId) {
                    try {
                        const confirm = await Swal.fire({
                            title: 'Are you sure?',
                            text: 'This action cannot be undone.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete it!'
                        });

                        if (confirm.isConfirmed) {
                            const response = await fetch(`/product/delete/admin/${productId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });
                            const data = await response.json();
                            if (data.success) {
                                Swal.fire('Deleted!', 'Product has been deleted.', 'success');
                                this.fetchProducts();
                            } else {
                                Swal.fire('Error', data.message || 'Failed to delete.', 'error');
                            }
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Unexpected error.', 'error');
                    }
                }
            }))
        });
    </script>
@endpush
