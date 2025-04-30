@extends('layouts.admin')

@section('content')
    <div x-data="adminFarmerManager" x-init="init()" class="space-y-6 mb-20">

        <div class="bg-white p-4 rounded-lg shadow space-y-4 sm:space-y-0 sm:flex sm:items-center sm:justify-between">

            <!-- Search Box -->
            <div class="flex flex-col sm:flex-row sm:items-center w-full sm:w-2/3">
                <div class="relative flex-grow">
                    <input x-model="search" @input.debounce.500ms="fetchFarmers" type="text"
                        placeholder="Search by Username..."
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:ring-primary-green focus:border-primary-green">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </div>
                </div>

                <div class="mt-3 sm:mt-0 sm:ml-3">
                    <select x-model="status" @change="fetchFarmers"
                        class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md focus:ring-primary-green focus:border-primary-green text-sm">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
            </div>

        </div>


        <!-- Loading Spinner -->
        <div x-show="loading" class="mb-6 p-8 text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
            <p class="mt-2 text-sm text-gray-600">Loading products...</p>
        </div>

        <!-- Farmer Table -->
        <div x-show="!loading" class="overflow-x-auto bg-white p-4 rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Division
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">District
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Upazila
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Union
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Village
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NID</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grows
                        </th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="farmer in farmers.data" :key="farmer.id">
                        <tr>
                            <td class="px-3 py-2 text-sm" x-text="farmer.id"></td>
                            <td class="px-3 py-2">
                                <div x-data="{ loaded: false }" class="relative w-10 h-10">
                                    <div x-show="!loaded"
                                        class="absolute inset-0 flex items-center justify-center bg-gray-100 z-10">
                                        <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <img :src="farmer.image ? `/storage/${farmer.image}` : '/images/placeholder.png'"
                                        @load="loaded = true" loading="lazy"
                                        class="h-10 w-10 object-cover rounded transition-opacity duration-300"
                                        :class="{ 'opacity-0': !loaded, 'opacity-100': loaded }">
                                </div>
                            </td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.username"></td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.division"></td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.district"></td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.upazila"></td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.union"></td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.village"></td>
                            <td class="px-3 py-2 text-sm" x-text="farmer.nid"></td>
                            <td class="px-3 py-2 text-sm relative">
                                <template x-if="farmer.subcategories.length > 3">
                                    <div class="relative">
                                        <span x-text="farmer.subcategories.slice(0, 3).join(', ') + '...'"></span>
                                        <div
                                            class="absolute z-10 mt-2 bg-white border rounded shadow-md hidden group-hover:block">
                                            <ul class="p-2 space-y-1">
                                                <template x-for="subcategory in farmer.subcategories"
                                                    :key="subcategory">
                                                    <li x-text="subcategory" class="text-xs text-gray-600"></li>
                                                </template>
                                            </ul>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="farmer.subcategories.length <= 3">
                                    <span x-text="farmer.subcategories.join(', ')"></span>
                                </template>
                            </td>
                            <td class="px-3 py-2 text-sm">
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="text-gray-500 hover:text-primary-green">
                                        ⋯
                                    </button>
                                    <div x-show="open" @click.away="open = false"
                                        class="absolute right-0  w-40 bg-white border border-gray-200 rounded-md shadow-lg z-20">
                                        <ul class="py-1">
                                            <li><button @click="updateStatus(farmer.id, 'active')"
                                                    class="block w-full text-left px-4 py-1 text-sm hover:bg-gray-100">Activate</button>
                                            </li>
                                            <li><button @click="updateStatus(farmer.id, 'inactive')"
                                                    class="block w-full text-left px-4 py-1 text-sm hover:bg-gray-100">Deactivate</button>
                                            </li>
                                            <li><button @click="updateStatus(farmer.id, 'suspended')"
                                                    class="block w-full text-left px-4 py-1 text-sm hover:bg-gray-100">Suspend</button>
                                            </li>
                                            <li><button @click="deleteFarmer(farmer.id)"
                                                    class="w-full text-left px-4 py-1 text-sm text-red-500 hover:bg-gray-100">Delete</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- No Farmers Found -->
            <div x-show="farmers.data.length === 0 && !loading"
                class="flex flex-col items-center justify-center text-center p-10 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-lg font-semibold">No farmers matched based on your search or filter.</p>
                <p class="text-sm mt-1">Refresh and try again!</p>
            </div>

            <!-- Pagination -->
            <div x-show="farmers.data.length > 0 && !loading" class="flex justify-center mt-6">
                <template x-for="page in farmers.last_page" :key="page">
                    <button @click="fetchFarmers(page)"
                        :class="{
                            'bg-primary-green text-white': page === farmers.current_page,
                            'bg-gray-200 text-gray-700 hover:bg-primary-green hover:text-white': page !== farmers
                                .current_page
                        }"
                        class="mx-1 px-3 py-1 rounded text-sm">
                        <span x-text="page"></span>
                    </button>
                </template>
            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('adminFarmerManager', () => ({
                farmers: {
                    data: []
                },
                loading: false,
                search: '',
                status: '',
                init() {
                    this.fetchFarmers();
                },
                async fetchFarmers(page = 1) {
                    this.loading = true;
                    try {
                        const params = new URLSearchParams({
                            search: this.search,
                            status: this.status,
                            page: page
                        });
                        const response = await fetch(`/admin/farmers?${params.toString()}`);
                        const data = await response.json();
                        if (data.success) {
                            this.farmers = data.farmers;
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Failed to fetch farmers.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },
                async updateStatus(farmerId, status) {
                    try {
                        const response = await fetch(`/admin/farmers/${farmerId}/status`, {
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
                            Swal.fire('Success', data.message || 'Status updated successfully.',
                                'success');
                            this.fetchFarmers();
                        } else {
                            Swal.fire('Error', data.message || 'Failed to update status.', 'error');
                        }

                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Unexpected error occurred.', 'error');
                    }
                },
                async deleteFarmer(farmerId) {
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
                            const response = await fetch(`/admin/farmers/${farmerId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });

                            const data = await response.json();

                            if (data.success) {
                                Swal.fire('Deleted!', data.message ||
                                    'Farmer deleted successfully.', 'success');
                                this.fetchFarmers();
                            } else {
                                Swal.fire('Error', data.message || 'Failed to delete farmer.',
                                    'error');
                            }
                        }

                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Unexpected error occurred.', 'error');
                    }
                },

            }))
        });
    </script>
@endpush
