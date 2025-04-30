@extends('layouts.admin')

@section('content')
<div x-data="storeManagerAdmin" x-init="init()" class="space-y-6 mb-20">

<!-- Search and Filter Section -->
<div class="bg-white p-4 rounded-lg shadow flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

    <!-- Input and Dropdown -->
    <div class="flex flex-col sm:flex-row sm:items-center w-full sm:w-2/3 gap-3">

        <!-- Search Input -->
        <div class="relative w-full">
            <input x-model="search" @input.debounce.500ms="fetchStoreManagers(1)" 
                type="text" placeholder="Search by Username..." 
                class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:ring-primary-green focus:border-primary-green">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </div>
        </div>

        <!-- Status Dropdown -->
        <div class="w-full sm:w-40">
            <select x-model="status" @change="fetchStoreManagers(1)" 
                class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md focus:ring-primary-green focus:border-primary-green text-sm">
                <option value="">All Status</option>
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
        <p class="mt-2 text-sm text-gray-600">Loading Store Managers...</p>
    </div>

    <!-- Table Section -->
    <div x-show="!loading" class="overflow-x-auto bg-white p-4 rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <template x-for="header in ['ID','Image','Username','Division','District','Upazila','Union','Village','NID','Start','End','Store','Action']" :key="header">
                        <th class="px-3 py-2 text-xs text-left text-gray-500 uppercase tracking-wider" x-text="header"></th>
                    </template>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <template x-for="manager in storeManagers.data" :key="manager.id">
                    <tr>
                        <td class="px-3 py-2 text-sm" x-text="manager.id"></td>
                        <td class="px-3 py-2">
                            <img :src="generateImageUrl(manager.user?.image)" class="h-10 w-10 rounded-full object-cover">
                        </td>
                        <td class="px-3 py-2 text-sm" x-text="manager.user?.username"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.division?.name || '-'"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.district?.name || '-'"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.upazila?.name || '-'"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.union?.name || '-'"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.village || '-'"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.nid || '-'"></td>
                        <td class="px-3 py-2 text-sm" x-text="formatTime(manager.start_time)"></td>
                        <td class="px-3 py-2 text-sm" x-text="formatTime(manager.end_time)"></td>
                        <td class="px-3 py-2 text-sm" x-text="manager.store?.name || 'Unassigned'"></td>
                        
                        <td class="px-3 py-2 text-sm">
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="text-gray-500 hover:text-primary-green p-1 rounded-full">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 12h.01M12 12h.01M19 12h.01" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-transition
                                    class="absolute right-0 top-8 w-36 bg-white border border-gray-200 rounded-md shadow-md z-10">
                                    <ul class="py-1 text-sm">
                                        <li><button @click="changeStatus(manager.id, 'active')" class="block w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown rounded-t-md">Activate</button></li>
                                        <li><button @click="changeStatus(manager.id, 'inactive')" class="block w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Deactivate</button></li>
                                        <li><button @click="changeStatus(manager.id, 'suspended')" class="block w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Suspend</button></li>
                                        <li><button @click="openAssignModal(manager.id)" class="block w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Assign Store</button></li>
                                        <li><button @click="deleteStoreManager(manager.id)" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-100 rounded-b-md">Delete</button></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>

        <!-- No Data Found -->
        <div x-show="storeManagers.data.length === 0 && !loading" class="py-10 text-center text-gray-400">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="mt-2 text-sm">No Store Managers found based on your filter or search.</p>
        </div>

        <!-- Pagination -->
		<div x-show="storeManagers.data.length > 0 && !loading" class="flex justify-center mt-6">
			<template x-for="page in storeManagers.last_page" :key="page">
				<button @click="fetchProducts(page)"
					:class="{
						'bg-primary-green text-white': page === storeManagers.current_page,
						'bg-gray-200 text-gray-700 hover:bg-primary-green hover:text-white': page !== storeManagers
							.current_page
					}"
					class="mx-1 px-3 py-1 rounded text-sm">
					<span x-text="page"></span>
				</button>
			</template>
		</div>

    </div>

    <!-- Modal for Assign Store -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-30 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
            <h2 class="text-lg font-semibold mb-4">Assign Store ID</h2>
            <input x-model="selectedStoreId" type="number" placeholder="Enter Store ID..." 
                class="block w-full mb-4 py-2 border-gray-300 rounded-md focus:ring-primary-green focus:border-primary-green">
            <div class="flex justify-end space-x-2">
                <button @click="assignStore" class="bg-primary-green text-white px-4 py-2 rounded">Assign</button>
                <button @click="closeModal" class="bg-gray-300 text-gray-800 px-4 py-2 rounded">Cancel</button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('storeManagerAdmin', () => ({
        storeManagers: { data: [] },
        loading: false,
        search: '',
        status: '',
        showModal: false,
        selectedManagerId: null,
        selectedStoreId: null,

        init() {
            this.fetchStoreManagers(1);
        },

        generateImageUrl(path) {
            if (!path) return '/images/placeholder.png';
            return `${window.location.origin}/storage/${path.replace(/^\//, '')}`;
        },

        formatTime(time) {
            return time ? time.substring(0,5) : '-';
        },

        async fetchStoreManagers(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    search: this.search,
                    status: this.status,
                    page: page
                });
                const res = await fetch(`/admin/store-managers?${params}`);
                const data = await res.json();
                if (data.success) this.storeManagers = data.storeManagers;
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Cannot fetch data.', 'error');
            } finally {
                this.loading = false;
            }
        },

        paginationPages() {
            if (!this.storeManagers.last_page) return [];
            return Array.from({ length: this.storeManagers.last_page }, (_, i) => i + 1);
        },

        async changeStatus(id, status) {
            try {
                const res = await fetch(`/admin/store-managers/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status })
                });
                const data = await res.json();
                if (data.success) {
                    Swal.fire('Success', data.message, 'success');
                    this.fetchStoreManagers();
                } else {
                    Swal.fire('Error', data.message || 'Failed to update', 'error');
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Unexpected error.', 'error');
            }
        },

        async deleteStoreManager(id) {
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
                    const res = await fetch(`/admin/store-managers/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                    const data = await res.json();
                    if (data.success) {
                        Swal.fire('Deleted!', data.message, 'success');
                        this.fetchStoreManagers();
                    } else {
                        Swal.fire('Error', data.message || 'Failed to delete', 'error');
                    }
                } catch (err) {
                    console.error(err);
                    Swal.fire('Error', 'Unexpected error.', 'error');
                }
            }
        },

        openAssignModal(id) {
            this.selectedManagerId = id;
            this.selectedStoreId = null;
            this.showModal = true;
            document.body.classList.add('overflow-hidden');
        },

        closeModal() {
            this.showModal = false;
            document.body.classList.remove('overflow-hidden');
        },

        async assignStore() {
            if (!this.selectedStoreId) {
                Swal.fire('Warning', 'Please enter a store ID.', 'warning');
                return;
            }
            try {
                const res = await fetch(`/admin/store-managers/${this.selectedManagerId}/assign-store`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ store_id: this.selectedStoreId })
                });
                const data = await res.json();
                if (data.success) {
                    Swal.fire('Assigned!', data.message, 'success');
                    this.fetchStoreManagers();
                    this.closeModal();
                } else {
                    Swal.fire('Error', data.message || 'Failed to assign', 'error');
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Unexpected error.', 'error');
            }
        }
    }))
});
</script>
@endpush
