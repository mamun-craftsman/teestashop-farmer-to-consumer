@extends('layouts.agent')

@section('content')
<div x-data="farmerList({{ Auth::user()->agent->id }})" class="px-1 py-2 md:px-2">
    <h2 class="text-xl font-bold text-dark-brown mb-4">👥 Farmers you involved with</h2>

    <!-- Filter and Search -->
    <div class="flex flex-col sm:flex-row items-start md:items-center justify-between mb-6 gap-2 sm:gap-4">
        <select x-model="statusFilter" @change="fetchFarmers()" class="border p-2 w-full md:w-auto bg-white">
            <option value="pending">Pending</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="suspended">Suspended</option>


        </select>
        <input type="text" x-model="searchTerm" @input.debounce.500="fetchFarmers()" placeholder="Search by name or Phone..."
               class="border p-2 rounded w-full md:w-1/3 bg-white"/>
    </div>

    <!-- Loader -->
    <div x-show="loading" class="text-center py-4 text-sm text-gray-500">Loading...</div>

    <!-- No Records Message -->
    <div x-show="!loading && farmers.length === 0" class="text-center py-4 text-sm text-gray-500">No record matched.</div>

    <!-- Farmer Cards -->
    <div class="space-y-2 sm:space-y-3 lg:space-y-4" x-show="!loading && farmers.length > 0">
        <template x-for="farmer in farmers" :key="farmer.id">
            <div class="border p-1 sm:p-2 lg:p-3 rounded shadow flex justify-between items-center bg-white min-w-[300px]">
                <div>
                    <div class="font-semibold text-dark-brown text-sm sm:text-base" x-text="farmer.user.username"></div>
                    <div class="text-sm text-gray-500" x-text="'🏡 Village: ' + farmer.village"></div>
                    <div class="text-sm text-primary-green" x-text="'📊 Status: ' + farmer.user.status"></div>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="text-xl">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>

                    <div x-show="open" @click.away="open = false"
                         class="absolute right-0 -top-6 bg-white shadow-lg rounded w-32 z-50 border">
                        <button @click="showDetails(farmer)"
                                class="w-full px-2 py-1 text-left hover:bg-gray-100">Details</button>
                        <span class="mt-2 font-bold text-sm px-1 py-1">Change Status</span>
                        <button @click="changeFarmerStatus(farmer.id, 'active')"
                                class="w-full px-2 py-1 text-left hover:bg-green-100">Activate</button>
                        <button @click="changeFarmerStatus(farmer.id, 'inactive')"
                                class="w-full px-2 py-1 text-left hover:bg-yellow-100">Inactivate</button>
                        <button @click="changeFarmerStatus(farmer.id, 'suspended')"
                                class="w-full px-2 py-1 text-left hover:bg-red-100">Suspend</button>
                    </div>
                </div>
            </div>
        </template>

        <!-- Pagination -->
        <div class="mt-6 mb-12" x-show="paginationLinks">
            <div x-html="paginationLinks"></div>
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" x-cloak
         class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-2xl -top-7 h-[92%] overflow-auto p-3 md:p-6 relative">
            <div class="flex justify-between items-center mb-4 sticky top-0 bg-white z-10">
                <h3 class="text-lg font-bold">👤 Farmer Details</h3>
                <button @click="closeModal" class="text-lg">❌</button>
            </div>
            <div class="space-y-3">
                <img :src="selectedFarmer.user.image_url" class="h-24 w-24 rounded-full object-cover border mx-auto" alt="User Image">
                <div class="text-center"><strong>NID:</strong> <span x-text="selectedFarmer.nid"></span></div>
                <div>
                    <strong>Grows:</strong>
                    <ul class="list-disc ml-5">
                        <template x-for="subcategory in selectedFarmer.subcategory_list" :key="subcategory.id">
                            <li x-text="subcategory.name"></li>
                        </template>
                    </ul>                    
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

                // Handle pagination or non-paginated URLs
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
                        html += `<a href='#' @click.prevent=\"fetchFarmers('${link.url}')\" class='mx-1 px-3 py-1 border rounded ${link.active ? 'bg-green-200' : ''}'>${link.label}</a>`;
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
                document.body.classList.remove('overflow-hidden');
            },
            changeFarmerStatus(farmerId, status) {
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
                                title: res.message || 'Status updated!',
                                showConfirmButton: false,
                                timer: 3000
                            });
                            this.fetchFarmers();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: res.error || 'Could not update status.'
                            });
                        }
                        this.loading = false;
                    })
                    .catch(() => {
                        this.loading = false;
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Server error occurred.' });
                    });
            },
        }
    }
</script>
@endsection