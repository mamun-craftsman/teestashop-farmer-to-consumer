@extends('layouts.admin')

@section('content')
<div x-data="mediumBusinessAdmin" x-init="init()" class="space-y-6 mb-20">

    <!-- Search and Filter Section -->
    <div class="bg-white p-4 rounded-lg shadow flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="w-full sm:flex sm:gap-2">
            <div class="relative flex-1">
                <input x-model="search" @input.debounce.500ms="fetchMediumBusinesses(1)" type="text"
                    placeholder="Search by Username..." 
                    class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:ring-primary-green focus:border-primary-green">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>
            <div class="flex-1 mt-2 sm:mt-0 w-full sm:max-w-[200px]">
                <select x-model="status" @change="fetchMediumBusinesses(1)"
                    class="w-full py-2 px-2 border border-gray-300 bg-white rounded-md focus:ring-primary-green focus:border-primary-green text-sm">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
        </div>
    </div>

	<div x-show="loading" class="mb-6 p-8 text-center">
		<div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-green-500"></div>
		<p class="mt-2 text-sm text-gray-600">Loading...</p>
	</div>

    <!-- Table Section -->
    <div x-show="!loading" class="overflow-x-auto bg-white p-1 sm:p-2 md:p-3 lg:p-4 rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <template x-for="header in ['ID','Image','Username','Division','District','Upazila','Union','Address','NID','Demand','Certificate','Actions']" :key="header">
                        <th class="px-2 py-1 text-left text-gray-600 uppercase tracking-wider" x-text="header"></th>
                    </template>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <template x-for="business in mediumBusinesses.data" :key="business.id">
                    <tr>
                        <td class="px-3 py-2" x-text="business.id"></td>
                        <td class="px-3 py-2"><img :src="generateImageUrl(business.user?.image)" class="h-10 w-10 rounded-full object-cover"></td>
                        <td class="px-3 py-2 truncate w-full" x-text="business.user?.username"></td>
                        <td class="px-3 py-2" x-text="business.division?.name || '-'"></td>
                        <td class="px-3 py-2" x-text="business.district?.name || '-'"></td>
                        <td class="px-3 py-2" x-text="business.upazila?.name || '-'"></td>
                        <td class="px-3 py-2" x-text="business.union?.name || '-'"></td>
                        <td class="px-3 py-2" x-text="business.address || '-'"></td>
                        <td class="px-3 py-2" x-text="business.nid || '-'"></td>

                        <!-- Desired Products Dropdown -->
                        <td class="px-3 py-2">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="text-primary-green text-xs underline">View</button>
                                <div x-show="open" @click.away="open = false" class="absolute mt-2 w-40 max-h-40 overflow-y-auto bg-white border rounded shadow z-20 p-2">
                                    <template x-for="sub in business.desired_products_list || []" :key="sub.id">
                                        <div x-text="sub.name" class="text-xs py-1 border-b"></div>
                                    </template>
                                    <template x-if="(business.desired_products_list || []).length === 0">
                                        <div class="text-xs text-gray-400">No Products</div>
                                    </template>
                                </div>
                            </div>
                        </td>

                        <!-- Trade Certificate -->
                        <td class="px-3 py-2">
                            <template x-if="business.trade_certificate">
                                <a :href="generateFileUrl(business.trade_certificate)" target="_blank" class="text-primary-green underline text-xs">View</a>
                            </template>
                            <template x-if="!business.trade_certificate">
                                <span class="text-xs text-gray-400">No File</span>
                            </template>
                        </td>

                        <!-- Actions -->
                        <td class="px-3 py-2">
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="text-gray-500 hover:text-primary-green p-1 rounded-full">
                                    ⋯
                                </button>
                                <div x-show="open" @click.away="open = false" x-transition
                                    class="absolute right-0 top-8 w-36 bg-white border border-gray-200 rounded-md shadow-md z-50">
                                    <ul class="py-1 text-sm text-gray-700">
                                        <li><button @click="changeStatus(business.id, 'active')" class="w-full text-left px-4 py-2 hover:bg-green-300 hover:text-dark-brown">Activate</button></li>
                                        <li><button @click="changeStatus(business.id, 'inactive')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Deactivate</button></li>
                                        <li><button @click="changeStatus(business.id, 'suspended')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Suspend</button></li>
                                        <li><button @click="deleteMediumBusiness(business.id)" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-100">Delete</button></li>
                                    </ul>
                                </div>
                            </div>
                        </td>

                    </tr>
                </template>
            </tbody>
        </table>

        <!-- No Data -->
        <div x-show="mediumBusinesses.data.length === 0 && !loading" class="py-10 text-center text-gray-400">
			<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>
            <p class="mt-2 text-sm">No Medium Businesses found.</p>
        </div>

        <!-- Pagination -->
        <div x-show="mediumBusinesses.last_page >= 1" class="flex justify-center items-center gap-1 mt-6 flex-wrap">
            <template x-for="page in paginationPages()" :key="page">
                <template x-if="page === '...'">
                    <span class="px-2">...</span>
                </template>
                <template x-if="page !== '...'">
                    <button @click="fetchMediumBusinesses(page)"
                        class="px-3 py-1 rounded border text-sm"
                        :class="page === mediumBusinesses.current_page ? 'bg-primary-green text-white' : 'bg-white hover:bg-primary-green hover:text-white'"
                        x-text="page"></button>
                </template>
            </template>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('mediumBusinessAdmin', () => ({
        mediumBusinesses: { data: [] },
        loading: false,
        search: '',
        status: '',

        init() {
            this.fetchMediumBusinesses(1);
        },

        generateImageUrl(path) {
            return path ? `${window.location.origin}/storage/${path}` : '/images/placeholder.png';
        },

        generateFileUrl(path) {
            return path ? `${window.location.origin}/storage/${path}` : '#';
        },

        async fetchMediumBusinesses(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    search: this.search,
                    status: this.status,
                    page: page,
                    per_page: 15
                });
                const res = await fetch(`/admin/medium-businesses?${params}`);
                const data = await res.json();
                if (data.success) {
                    this.mediumBusinesses = data.mediumBusinesses;
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', 'Something went wrong.', 'error');
            } finally {
                this.loading = false;
            }
        },

        paginationPages() {
            const total = this.mediumBusinesses.last_page || 1;
            const current = this.mediumBusinesses.current_page || 1;
            const range = 2;
            const pages = [];

            if (total <= 7) {
                for (let i = 1; i <= total; i++) pages.push(i);
            } else {
                if (current > 3) pages.push(1);
                if (current > 4) pages.push('...');
                for (let i = current - range; i <= current + range; i++) {
                    if (i > 0 && i <= total) pages.push(i);
                }
                if (current < total - 3) pages.push('...');
                if (current < total - 2) pages.push(total);
            }
            return pages;
        },

        async changeStatus(id, status) {
            try {
                const res = await fetch(`/admin/medium-businesses/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status })
                });
                const data = await res.json();
                if (data.success) {
                    Swal.fire('Success', data.message || 'Updated.', 'success');
                    this.fetchMediumBusinesses(this.mediumBusinesses.current_page || 1);
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', 'Failed to update.', 'error');
            }
        },

        async deleteMediumBusiness(id) {
            const confirm = await Swal.fire({
                title: 'Are you sure?',
                text: 'Deleting this will delete the user account also!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            });

            if (confirm.isConfirmed) {
                try {
                    const res = await fetch(`/admin/medium-businesses/${id}/delete`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const data = await res.json();
                    if (data.success) {
                        Swal.fire('Deleted!', data.message || 'Deleted successfully.', 'success');
                        this.fetchMediumBusinesses(this.mediumBusinesses.current_page || 1);
                    } else {
                        Swal.fire('Error', data.message || 'Failed to delete.', 'error');
                    }
                } catch (error) {
                    console.error(error);
                    Swal.fire('Error', 'Unexpected error.', 'error');
                }
            }
        }
    }))
});
</script>
@endpush
