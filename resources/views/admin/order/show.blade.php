@extends('layouts.admin')

@section('content')
    <div x-data="orderPage" x-init="fetchOrders()" class="max-w-4xl mx-auto p-1 sm:p-2 md:p-3 lg:p-4 space-y-2 md:space-y-4 mb-20">

        <!-- Search & Filter -->
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input  type="text"
				x-model="filters.order_number"
				@input="fetchOrders(1)"
                    placeholder="Search Order #"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-green" />
            </div>
            <select x-model="filters.status" @change="fetchOrders()"
                class="w-full sm:w-1/3 px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-green">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="on_delivery">On Delivery</option>
                <option value="completed">Completed</option>
                <option value="canceled">Canceled</option>
            </select>
        </div>

        <div x-show="loading" class="mb-6 p-8 text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
            <p class="mt-2 text-sm text-gray-600">Loading Orders...</p>
        </div>

        <!-- No Orders Found -->
        <template x-if="!loading && orders.length === 0">
            <div class="text-center py-16">
                <img src="{{ asset('icons/no-data.svg') }}" alt="No Orders" class="mx-auto h-32 mb-6">
                <p class="text-gray-400 text-lg">Order Number is wrongly typed or no order is not under this status</p>
            </div>
        </template>

        <!-- Order Cards -->
        <template x-if="!loading && orders.length > 0">
            <div class="space-y-1 sm:space-y-2 lg:space-y-3">
                <template x-for="order in orders" :key="order.id">
                    <div class="bg-white rounded-xl shadow p-2 md:p-4 flex justify-between items-start space-x-4">
                        <div class="flex-1 space-y-1">
                            <h3 class="text-md font-semibold text-gray-800" x-text="`# ${order.order_number}`"></h3>
                            <p class="text-sm text-gray-600" x-text="order.username"></p>
                            <p class="text-sm"><span class="font-medium">Total:</span> ৳<span x-text="order.total"></span>
                            </p>
                            <p class="text-sm"><span class="font-medium">Address:</span> <span
                                    x-text="order.address"></span></p>
                            <p class="text-xs text-gray-400" x-text="new Date(order.updated_at).toLocaleString()"></p>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-2 text-gray-500 hover:text-primary-green">
                                <i class="fas fa-ellipsis-v text-lg"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 top-7 text-base w-44 bg-white border rounded-lg shadow-lg z-20">
                                <template x-for="status in ['processing','on_delivery','completed','canceled']"
                                    :key="status">
                                    <button @click="updateStatus(order.id, status)"
                                        class="w-full px-2 sm:px-3 lg:px-4 py-1 md:py-2 text-left hover:bg-green-50"
                                        x-text="status.replace('_',' ').toUpperCase()"></button>
                                </template>
                                <button @click="viewDetails(order)"
                                    class="w-full px-2 sm:px-3 lg:px-4 py-1 md:py-2 text-left text-primary-green font-semibold hover:bg-green-50">Details</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <!-- Pagination -->
        <div x-show="!loading && meta.total > meta.per_page" class="flex justify-center items-center gap-1 mt-6">
            <button @click="fetchOrders(meta.current_page - 1)" :disabled="meta.current_page === 1"
                class="px-3 py-1 rounded border text-sm"
                :class="meta.current_page === 1 ? 'bg-gray-200 text-gray-500' : 'bg-primary-green text-white'">Prev</button>

            <template x-for="page in meta.last_page" :key="page">
                <button @click="fetchOrders(page)" class="px-3 py-1 rounded border text-sm"
                    :class="page === meta.current_page ? 'bg-primary-green text-white' :
                        'bg-gray-100 text-gray-700 hover:bg-primary-green hover:text-white'"
                    x-text="page"></button>
            </template>

            <button @click="fetchOrders(meta.current_page + 1)" :disabled="meta.current_page === meta.last_page"
                class="px-3 py-1 rounded border text-sm"
                :class="meta.current_page === meta.last_page ? 'bg-gray-200 text-gray-500' : 'bg-primary-green text-white'">Next</button>
        </div>

        <!-- Details Modal (unchanged) -->
        <div x-show="showModal" x-cloak x-transition.opacity
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div @click.away="closeModal()"
                class="bg-white shadow-lg max-w-lg w-full max-h-[80vh] overflow-hidden flex flex-col">
                <div class="sticky top-0 bg-primary-green text-white px-4 py-3 flex justify-between items-center">
                    <h2 class="text-sm lg:text-lg font-bold" x-text="`Order #${selectedOrder.order_number}`"></h2>
                    <button @click="closeModal()" class="text-white text-2xl">&times;</button>
                </div>
                <div class="p-1 sm:p-2 lg:p-4 overflow-y-auto space-y-3 flex-1">
                    <p><strong>User:</strong> <span class="text-xs font-semibold" x-text="selectedOrder.username"></span></p>
                    <p><strong>Contact:</strong> <span x-text="selectedOrder.contact_phone"></span></p>
                    <p><strong>Status:</strong> <span x-text="selectedOrder.status"></span></p>
                    <p><strong>Total:</strong> ৳<span x-text="selectedOrder.total"></span></p>
                    <h3 class="font-semibold mt-4">Products:</h3>
                    <ul class="list-disc ml-4 lg:ml-5 space-y-1 text-xs md:text-sm">
                        <template x-for="item in selectedOrder.products" :key="item.slug">
                            <li>
                                <a :href="`/product/${item.slug}`" class="text-blue-400 hover:text-blue-600 hover:underline"
                                    x-text="item.slug"></a>
                                &times; <span x-text="item.qty"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('orderPage', () => ({
                orders: [],
                meta: {
                    current_page: 1,
                    last_page: 1,
                    total: 0,
                    per_page: 20
                },
                filters: {
                    order_number: '',
                    status: 'pending',
                    page: 1
                },
                loading: false,
                showModal: false,
                selectedOrder: {},

                async fetchOrders(page = 1) {
                   

					this.filters.page = page;
					this.loading = true;
					this.orders = [];
					const params = new URLSearchParams(this.filters).toString();
                    try {
                        const res = await fetch(`/admin/orders?${params}`);
                        const json = await res.json();
                        const data = json.orders.data.data || [];
                        this.orders = data;
                        this.meta = {
                            current_page: json.orders.data.current_page,
                            last_page: json.orders.data.last_page,
                            total: json.orders.data.total,
                            per_page: json.orders.data.per_page
                        };
                    } catch (e) {
                        console.error('Fetch error:', e);
                        this.orders = [];
                    } finally {
                        this.loading = false;
                    }
                },


                async updateStatus(id, status) {
                    const res = await fetch(`/admin/orders/${id}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status
                        })
                    });
                    const json = await res.json();
                    if (json.success) {
                        Swal.fire('Updated!', json.message, 'success');
                        this.fetchOrders(this.meta.current_page);
                    } else {
                        Swal.fire('Error!', json.message || 'Update failed', 'error');
                    }
                },

                viewDetails(order) {
                    this.selectedOrder = order;
                    this.showModal = true;
                    document.body.style.overflow = 'hidden';
                },
                closeModal() {
                    this.showModal = false;
                    document.body.style.overflow = '';
                }
            }));
        });
    </script>
@endpush
