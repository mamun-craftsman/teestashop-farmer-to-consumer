@extends('layouts.admin')

@section('content')
<div x-data="consumerAdmin" x-init="init()" class="space-y-6 mb-20">

    <!-- Search and Filter Section -->
    <div class="bg-white p-4 rounded-lg shadow space-y-4 sm:space-y-0 sm:flex sm:items-center sm:justify-between">
        <div class="flex flex-col sm:flex-row w-full sm:w-2/3">
            <div class="relative flex-grow">
                <input x-model="search" @input.debounce.500ms="fetchConsumers(1)" type="text"
                    placeholder="Search by Username..."
                    class="block w-full pl-10 pr-3 py-2 border-gray-300 rounded-md focus:ring-primary-green focus:border-primary-green">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 sm:mt-0 sm:ml-3 w-full sm:w-1/3">
                <select x-model="status" @change="fetchConsumers(1)"
                    class="block w-full py-2 px-2 border border-gray-300 bg-white rounded-md focus:ring-primary-green focus:border-primary-green text-sm">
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
		<p class="mt-2 text-sm text-gray-600">Loading Consumers...</p>
	</div>

    <!-- Table -->
	<div x-show="!loading" class="overflow-x-auto bg-white p-2 sm:p-4 rounded-lg shadow">

		<table class="min-w-full divide-y divide-gray-200">
			<thead class="bg-gray-50">
				<tr>
					<template x-for="header in ['ID','Image','Username','Division','District','Upazila','Union','Phone','Email','Actions']" :key="header">
						<th class="px-2 sm:px-4 py-2 text-xs sm:text-sm text-left text-gray-500 uppercase tracking-wider" x-text="header"></th>
					</template>
				</tr>
			</thead>
	
			<tbody class="bg-white divide-y divide-gray-200">
				<template x-for="consumer in consumers.data" :key="consumer.id">
					<tr class="text-gray-700">
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.id"></td>
						<td class="px-2 sm:px-4 py-2">
							<div class="flex justify-center">
								<img :src="generateImageUrl(consumer.user?.image)" class="h-10 w-10 rounded-full object-cover">
							</div>
						</td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm whitespace-nowrap" x-text="consumer.user?.username || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.division?.name || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.district?.name || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.upazila?.name || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.union?.name || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.phone || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm" x-text="consumer.email || '-'"></td>
						<td class="px-2 sm:px-4 py-2 text-xs sm:text-sm">
							<div class="relative" x-data="{ open: false }">
								<button @click="open = !open" class="text-gray-500 hover:text-primary-green p-1">
									<i class="fas fa-ellipsis-h text-lg font-bold"></i>
								</button>
								<div x-show="open" @click.away="open = false" x-transition
									class="absolute right-0 top-4 w-36 bg-white border border-gray-200 rounded-md shadow-md z-50">
									<ul class="py-1 text-sm text-gray-700">
										<li><a :href="`/admin/consumers/${consumer.id}/details`" class="w-full block px-4 py-2 hover:bg-primary-green hover:text-dark-brown rounded-t-md">Details</a></li>
										<li><button @click="changeStatus(consumer.id, 'active')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Activate</button></li>
										<li><button @click="changeStatus(consumer.id, 'inactive')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown">Deactivate</button></li>
										<li><button @click="changeStatus(consumer.id, 'suspended')" class="w-full text-left px-4 py-2 hover:bg-primary-green hover:text-dark-brown rounded-b-md">Suspend</button></li>
									</ul>
								</div>
							</div>
						</td>
					</tr>
				</template>
			</tbody>
		</table>
	
		<!-- No Data Found -->
		<div x-show="consumers.data.length === 0 && !loading" class="text-center p-10 text-gray-400">
			<svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
					d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>
			<p class="mt-2 text-sm">No Consumers found.</p>
		</div>
	
		<!-- Pagination -->
		<div x-show="consumers.data.length > 0 && !loading" class="flex flex-wrap justify-center mt-6 gap-2">
			<template x-for="page in consumers.last_page" :key="page">
				<button @click="fetchConsumers(page)"
					class="px-3 py-1 rounded text-sm border"
					:class="{
						'bg-primary-green text-white': page === consumers.current_page,
						'bg-white text-gray-700 hover:bg-primary-green hover:text-white': page !== consumers.current_page
					}"
					x-text="page">
				</button>
			</template>
		</div>
	
	</div>
	

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('consumerAdmin', () => ({
        consumers: { data: [] },
        search: '',
        status: '',
        loading: false,

        init() {
            this.fetchConsumers(1);
        },

        generateImageUrl(path) {
            if (!path) return '/icons/placeholder.png';
            return `${window.location.origin}/storage/${path.replace(/^\//, '')}`;
        },

        async fetchConsumers(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    search: this.search,
                    status: this.status,
                    page: page
                });
                const response = await fetch(`/admin/consumers?${params.toString()}`);
                const data = await response.json();
                if (data.success) {
                    this.consumers = data.consumers;
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', 'Failed to fetch consumers.', 'error');
            } finally {
                this.loading = false;
            }
        },

        async changeStatus(id, status) {
            try {
                const response = await fetch(`/admin/consumers/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status })
                });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Success', data.message || 'Status updated.', 'success');
                    this.fetchConsumers(this.consumers.current_page || 1);
                } else {
                    Swal.fire('Error', data.message || 'Failed to update.', 'error');
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', 'Unexpected error occurred.', 'error');
            }
        }
    }))
});
</script>
@endpush
