@extends('layouts.agent')

@section('content')
<div x-data="farmerList({{ Auth::user()->agent->id }})" class="px-1 py-2 md:px-4">
    <h2 class="text-xl md:text-2xl font-bold text-dark-brown mb-4">Farmer Management</h2>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-3">
        <select x-model="statusFilter" @change="fetchFarmers()" class="border p-2 rounded w-full sm:w-auto bg-white text-sm">
            <option value="pending">Pending Approval</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="suspended">Suspended</option>
        </select>
        <input type="text" x-model="searchTerm" @input.debounce.500="fetchFarmers()" placeholder="Search name or phone..."
               class="border p-2 rounded w-full sm:w-64 bg-white text-sm"/>
    </div>

    <div x-show="loading" class="text-center py-8 text-sm text-gray-500">Loading farmers...</div>

    <div x-show="!loading && farmers.length === 0" class="text-center py-8 text-sm text-gray-500">
        No farmers found. Try changing the status filter.
    </div>

    <div class="space-y-3" x-show="!loading && farmers.length > 0">
        <template x-for="farmer in farmers" :key="farmer.id">
            <div class="border rounded-lg shadow-sm bg-white overflow-visible hover:shadow-md transition relative">
                <div class="flex items-center gap-3 p-3">
                    <img :src="farmer.user.image ? '/storage/' + farmer.user.image : '/images/default-avatar.jpg'" 
                         :alt="farmer.user.name"
                         class="w-14 h-14 rounded-full object-cover flex-shrink-0 border-2 border-gray-200">
                    
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-dark-brown text-base truncate" x-text="farmer.user.name"></h3>
                        <p class="text-sm text-gray-600 truncate" x-text="farmer.user.phone"></p>
                        <p class="text-xs text-gray-500 mt-1" x-text="farmer.village"></p>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        <div class="w-3 h-3 rounded-full"
                             :class="{
                                 'bg-yellow-400': farmer.user.status === 'pending',
                                 'bg-green-500': farmer.user.status === 'active',
                                 'bg-gray-400': farmer.user.status === 'inactive',
                                 'bg-red-500': farmer.user.status === 'suspended'
                             }"
                             :title="farmer.user.status.charAt(0).toUpperCase() + farmer.user.status.slice(1)">
                        </div>

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-2 hover:bg-gray-100 rounded">
                                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false"
                                 x-transition
                                 class="absolute right-0 top-full mt-1 bg-white shadow-lg rounded border w-40 z-[100]">
                                <button @click="showDetails(farmer); open = false"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 border-b">
                                    View Details
                                </button>
                                <div class="px-3 py-1 text-xs font-semibold text-gray-500 bg-gray-50">Change Status</div>
                                <button @click="changeFarmerStatus(farmer.id, 'active'); open = false"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-green-50 text-green-700">
                                    Activate
                                </button>
                                <button @click="changeFarmerStatus(farmer.id, 'inactive'); open = false"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-yellow-50 text-yellow-700">
                                    Inactivate
                                </button>
                                <button @click="changeFarmerStatus(farmer.id, 'suspended'); open = false"
                                        class="w-full px-4 py-2 text-left text-sm hover:bg-red-50 text-red-700">
                                    Suspend
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <div class="mt-6 mb-12 flex justify-center" x-show="paginationLinks">
            <div x-html="paginationLinks" class="flex flex-wrap gap-1"></div>
        </div>
    </div>

    <div x-show="modalOpen" x-cloak
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-auto rounded-lg shadow-xl">
            <div class="sticky top-0 bg-white border-b px-4 py-3 flex justify-between items-center z-10">
                <h3 class="text-lg font-bold text-dark-brown">Farmer Details</h3>
                <button @click="closeModal" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <div class="p-4 space-y-4" x-show="selectedFarmer">
                <div class="flex flex-col items-center">
                    <img :src="selectedFarmer.user.image ? '/storage/' + selectedFarmer.user.image : '/images/default-avatar.jpg'" 
                         class="w-24 h-24 rounded-full object-cover border-4 border-gray-200 mb-3" 
                         :alt="selectedFarmer.user.name">
                    <h4 class="text-lg font-semibold text-dark-brown" x-text="selectedFarmer.user.name"></h4>
                    <p class="text-sm text-gray-600" x-text="selectedFarmer.user.phone"></p>
                </div>

                <div class="border-t pt-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Status:</span>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full"
                                 :class="{
                                     'bg-yellow-400': selectedFarmer.user.status === 'pending',
                                     'bg-green-500': selectedFarmer.user.status === 'active',
                                     'bg-gray-400': selectedFarmer.user.status === 'inactive',
                                     'bg-red-500': selectedFarmer.user.status === 'suspended'
                                 }">
                            </div>
                            <span class="font-medium capitalize" x-text="selectedFarmer.user.status"></span>
                        </div>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">NID:</span>
                        <span class="font-medium" x-text="selectedFarmer.nid"></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Village:</span>
                        <span class="font-medium" x-text="selectedFarmer.village"></span>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <h5 class="font-semibold text-dark-brown mb-2">Products Grown:</h5>
                    <template x-if="selectedFarmer.subcategory_list && selectedFarmer.subcategory_list.length > 0">
                        <div class="flex flex-wrap gap-2">
                            <template x-for="subcategory in selectedFarmer.subcategory_list" :key="subcategory.id">
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm" x-text="subcategory.name"></span>
                            </template>
                        </div>
                    </template>
                    <template x-if="!selectedFarmer.subcategory_list || selectedFarmer.subcategory_list.length === 0">
                        <p class="text-sm text-gray-500">No products listed</p>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function farmerList(agentId) {
        return {
            farmers: [],
            paginationLinks: '',
            loading: false,
            modalOpen: false,
            selectedFarmer: null,
            statusFilter: 'pending',
            searchTerm: '',

            init() {
                this.fetchFarmers();
            },

            fetchFarmers(url = null) {
                this.loading = true;
                let fetchUrl = url || `/agent/farmer/fetch/${agentId}/${this.statusFilter}`;
                const searchParam = `search=${encodeURIComponent(this.searchTerm)}`;
                fetchUrl += fetchUrl.includes('?') ? `&${searchParam}` : `?${searchParam}`;

                fetch(fetchUrl)
                    .then(res => res.json())
                    .then(data => {
                        this.farmers = data.data || [];
                        this.renderPagination(data);
                        this.loading = false;
                    })
                    .catch(() => {
                        this.loading = false;
                        this.farmers = [];
                        this.paginationLinks = '';
                    });
            },

            renderPagination(data) {
                let html = '';
                (data.links || []).forEach(link => {
                    if (link.url) {
                        const activeClass = link.active ? 'bg-primary-green text-white' : 'bg-white text-gray-700 hover:bg-gray-100';
                        html += `<a href='#' @click.prevent=\"fetchFarmers('${link.url}')\" class='px-3 py-2 border rounded ${activeClass} text-sm'>${link.label.replace('&laquo;', '←').replace('&raquo;', '→')}</a>`;
                    }
                });
                this.paginationLinks = html;
            },

            showDetails(farmer) {
                this.selectedFarmer = farmer;
                this.modalOpen = true;
                document.body.classList.add('overflow-hidden');
            },

            closeModal() {
                this.modalOpen = false;
                this.selectedFarmer = null;
                document.body.classList.remove('overflow-hidden');
            },

            changeFarmerStatus(farmerId, status) {
                if (!confirm(`Are you sure you want to change this farmer's status to ${status}?`)) return;

                this.loading = true;
                fetch(`/agent/farmer/change/${agentId}/${farmerId}/${status}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: res.message || 'Status updated successfully',
                                showConfirmButton: false,
                                timer: 2500,
                                timerProgressBar: true
                            });
                            this.fetchFarmers();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: res.error || 'Could not update status.'
                            });
                            this.loading = false;
                        }
                    })
                    .catch(() => {
                        this.loading = false;
                        Swal.fire({ icon: 'error', title: 'Network Error', text: 'Unable to update status.' });
                    });
            },
        }
    }
</script>
@endsection
