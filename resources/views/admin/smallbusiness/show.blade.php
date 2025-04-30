@extends('layouts.admin')

@section('content')
    <div x-data="smallBusinessAdmin" x-init="init()" class="space-y-6 mb-20">

        <div class="bg-white p-4 rounded-lg shadow flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div class="flex flex-col sm:flex-row w-full sm:w-2/3 gap-2">
                <div class="relative flex-grow">
                    <input x-model="search" @input.debounce.500ms="fetchSmallBusinesses(1)" type="text"
                        placeholder="Search by Username..."
                        class="block w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-primary-green focus:border-primary-green transition placeholder:text-gray-400">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Status Dropdown -->
                <div class="relative">
                    <select x-model="status" @change="fetchSmallBusinesses(1)"
                        class="block w-full py-2 pl-3 pr-8 border border-gray-300 bg-white rounded-md focus:ring-primary-green focus:border-primary-green text-sm appearance-none transition">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 12a1 1 0 01-.707-.293l-3-3a1 1 0 111.414-1.414L10 9.586l2.293-2.293a1 1 0 111.414 1.414l-3 3A1 1 0 0110 12z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>


        <!-- Loading Spinner -->
        <div x-show="loading" class="mb-6 p-8 text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
            <p class="mt-2 text-sm text-gray-600">Loading Store Managers...</p>
        </div>

        <!-- Table Section -->
        <div x-show="!loading" class="overflow-x-auto bg-white p-4 rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <template
                            x-for="header in ['ID','Image','Username','Division','District','Upazila','Union','Address','NID', 'Demand','Action']"
                            :key="header">
                            <th class="px-3 py-2 text-xs text-left text-gray-500 uppercase tracking-wider" x-text="header">
                            </th>
                        </template>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="business in smallBusinesses.data" :key="business.id">
                        <tr>
                            <td class="px-3 py-2 text-sm" x-text="business.id"></td>
                            <td class="px-3 py-2">
                                <img :src="generateImageUrl(business.user?.image)"
                                    class="h-10 w-10 rounded-full object-cover">
                            </td>
                            <td class="px-3 py-2 text-sm truncate" x-text="business.user?.username || '-'"></td>
                            <td class="px-3 py-2 text-sm" x-text="business.division?.name || '-'"></td>
                            <td class="px-3 py-2 text-sm" x-text="business.district?.name || '-'"></td>
                            <td class="px-3 py-2 text-sm" x-text="business.upazila?.name || '-'"></td>
                            <td class="px-3 py-2 text-sm" x-text="business.union?.name || '-'"></td>
                            <td class="px-3 py-2 text-sm" x-text="business.address || '-'"></td>
                            <td class="px-3 py-2 text-sm" x-text="business.nid || '-'"></td>
                            <td class="px-3 py-2 text-sm">
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open"
                                        class="text-primary-green hover:underline text-sm turncate">
                                        View
                                    </button>
                                    <div x-show="open" @click.away="open = false" x-transition
                                        class="absolute bg-white shadow-md p-3 rounded-md mt-2 max-h-40 overflow-auto z-50 w-52">
                                        <template x-if="business.desired_list && business.desired_list.length > 0">
                                            <div class="flex flex-wrap gap-2">
                                                <template x-for="subcategory in business.desired_list"
                                                    :key="subcategory.id">
                                                    <span
                                                        class="inline-flex items-center rounded-full bg-primary-green px-2 py-1 text-xs font-semibold text-white">
                                                        <span x-text="subcategory.name"></span>
                                                    </span>
                                                </template>
                                            </div>
                                        </template>
                                        <template x-if="!business.desired_list || business.desired_list.length === 0">
                                            <p class="text-gray-400 text-xs">No products selected</p>
                                        </template>
                                    </div>
                                </div>
                            </td>


                            <td class="px-3 py-2 text-sm text-center">
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="text-gray-500 ">
                                        <i class="fas fa-ellipsis-h text-lg font-bold"></i>
                                    </button>
                                    <div x-show="open" @click.away="open = false" x-transition
                                        class="absolute right-0 top-4 w-32 bg-white border border-gray-200 rounded-md shadow-md z-50">
                                        <ul class="py-1 text-sm text-gray-700">
                                            <li><button @click="changeStatus(business.id, 'active')"
                                                    class="w-full text-left px-4 py-1 hover:bg-primary-green hover:text-dark-brown rounded-t-md">Activate</button>
                                            </li>
                                            <li><button @click="changeStatus(business.id, 'inactive')"
                                                    class="w-full text-left px-4 py-1 hover:bg-primary-green hover:text-dark-brown">Deactivate</button>
                                            </li>
                                            <li><button @click="changeStatus(business.id, 'suspended')"
                                                    class="w-full text-left px-4 py-1 hover:bg-primary-green hover:text-dark-brown rounded-b-md text-red-500">Suspend</button>
                                            </li>
                                            <li>
                                                <button @click="deleteSmallBusiness(manager.id)"
                                                    class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-100 rounded-b-md">
                                                    Delete
                                                </button>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <!-- No Data Found -->
            <div x-show="smallBusinesses.data.length == 0 && !loading" class="py-10 text-center text-gray-400">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="mt-2 text-sm">No Small Businesses found.</p>
            </div>

            <!-- Pagination -->
            <div x-show="smallBusinesses.data.length > 0 && !loading" class="flex justify-center mt-6">
                <template x-for="page in smallBusinesses.last_page" :key="page">
                    <button @click="fetchProducts(page)"
                        :class="{
                            'bg-primary-green text-white': page === smallBusinesses.current_page,
                            'bg-gray-200 text-gray-700 hover:bg-primary-green hover:text-white': page !==
                                smallBusinesses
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
            Alpine.data('smallBusinessAdmin', () => ({
                smallBusinesses: {
                    data: []
                },
                loading: false,
                search: '',
                status: '',

                init() {
                    this.fetchSmallBusinesses(1);
                },

                generateImageUrl(path) {
                    if (!path) return '/icons/placeholder.png';
                    return `${window.location.origin}/storage/${path.replace(/^\//, '')}`;
                },

                async fetchSmallBusinesses(page = 1) {
                    this.loading = true;
                    try {
                        const params = new URLSearchParams({
                            search: this.search,
                            status: this.status,
                            page: page
                        });
                        const response = await fetch(
                        `/admin/small-businesses?${params.toString()}`);
                        const data = await response.json();
                        if (data.success) {
                            this.smallBusinesses = data.smallBusinesses;
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Failed to fetch.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                paginationPages() {
                    if (!this.smallBusinesses.last_page) return [];
                    return Array.from({
                        length: this.smallBusinesses.last_page
                    }, (_, i) => i + 1);
                },

                async changeStatus(id, status) {
                    try {
                        const response = await fetch(`/admin/small-businesses/${id}/status`, {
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
                            Swal.fire('Success', data.message, 'success');
                            this.fetchSmallBusinesses(this.smallBusinesses.current_page);
                        } else {
                            Swal.fire('Error', data.message || 'Failed to update', 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Unexpected error.', 'error');
                    }
                },
                async deleteSmallBusiness(id) {
                    const confirm = await Swal.fire({
                        title: 'Are you sure?',
                        text: 'This cannot be undone!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete!'
                    });
                    if (confirm.isConfirmed) {
                        try {
                            const res = await fetch(`/admin/small-businesses/${id}/delete`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });
                            const data = await res.json();
                            if (data.success) {
                                Swal.fire('Deleted!', data.message, 'success');
                                this.fetchSmallBusinesses(1); // reload list
                            } else {
                                Swal.fire('Error', data.message || 'Failed to delete', 'error');
                            }
                        } catch (err) {
                            console.error(err);
                            Swal.fire('Error', 'Unexpected error.', 'error');
                        }
                    }
                },
            }))
        });
    </script>
@endpush
