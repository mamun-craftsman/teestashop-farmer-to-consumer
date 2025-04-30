@extends('layouts.admin')

@section('content')
    <div x-data="agentList()" x-init="init()"
        class="p-1 sm:p-2 md:p-3 lg:p-4 space-y-1 md:space-y-2 lg:space-y-3 mb-24 mt-8">

        <h1 class="text-xl font-bold text-dark-brown">🧑‍💼 Agent Management</h1>

        <!-- Filters + Search -->
        <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-6 gap-2 mb-4">
            <!-- Division Filter -->
            <div>
                <select x-model="filters.division_id" @change="fetchDistricts" class="border p-2 rounded w-full">
                    <option value="">Select Division</option>
                    <template x-for="division in divisions" :key="division.id">
                        <option :value="division.id" x-text="division.name"></option>
                    </template>
                </select>
            </div>

            <!-- District Filter -->
            <div>
                <select x-model="filters.district_id" @change="fetchUpazilas" class="border p-2 rounded w-full"
                    :disabled="!filters.division_id">
                    <option value="">Select District</option>
                    <template x-for="district in districts" :key="district.id">
                        <option :value="district.id" x-text="district.name"></option>
                    </template>
                </select>
            </div>

            <!-- Upazila Filter -->
            <div>
                <select x-model="filters.upazila_id" @change="fetchUnions" class="border p-2 rounded w-full"
                    :disabled="!filters.district_id">
                    <option value="">Select Upazila</option>
                    <template x-for="upazila in upazilas" :key="upazila.id">
                        <option :value="upazila.id" x-text="upazila.name"></option>
                    </template>
                </select>
            </div>

            <!-- Union Filter -->
            <div>
                <select x-model="filters.union_id" class="border p-2 rounded w-full" :disabled="!filters.upazila_id">
                    <option value="">Select Union</option>
                    <template x-for="union in unions" :key="union.id">
                        <option :value="union.id" x-text="union.name"></option>
                    </template>
                </select>
            </div>

            <!-- Search by Username -->
            <div>
                <input type="text" x-model="filters.search" @input.debounce.500="fetchAgents()"
                    placeholder="Search by username…" class="border p-2 rounded w-full">
            </div>
            <!-- Reset Button -->
            <div>
                <button @click="resetFilters" class="bg-gray-200 text-gray-600 p-2 rounded w-full">
                    Reset Filters
                </button>
            </div>
        </div>

        <!-- Loading -->
        <div x-show="loading" class="text-center text-gray-500">Loading agents…</div>

        <!-- No Data -->
        <div x-show="!loading && agents.length === 0" class="text-center text-gray-500">
            No agents found.
        </div>

        <!-- Agent List -->
        <div x-show="!loading && agents.length" class="space-y-1 md:space-y-2 mt-4">
            <template x-for="agent in agents" :key="agent.id">
                <div class="bg-white p-1 md:p-2 lg:p-3 rounded shadow flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img :src="agent.image_url" alt="" class="h-12 w-12 rounded-full object-cover border">
                        <div>
                            <div class="font-semibold text-xs sm:text-base" x-text="agent.username"></div>
                            <div class="text-xs text-gray-500"
                                x-text="agent.division + ' / ' + agent.district + ' / ' + agent.upazila + ' / ' + agent.union">
                            </div>
                            <div class="text-xs text-primary-green" x-text="'Status: ' + agent.status"></div>
							<div class="text-xs text-primary-green" x-text="'Job Hours: ' + agent.preferred_hours"></div>
                        </div>
                    </div>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="text-xl">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 -top-56 w-48 bg-white border rounded shadow-md z-50">
                            <div class="bg-gray-100 px-2 py-1 text-base font-semibold text-gray-700 rounded-t">
                                Update Status
                            </div>
                            <button @click="updateStatus(agent.id, 'active')"
                                class="block w-full p-1 md:px-1 md:py-1 hover:bg-gray-100 text-left">Activate</button>
                            <button @click="updateStatus(agent.id, 'inactive')"
                                class="block w-full p-1 md:px-1 md:py-1 hover:bg-gray-100 text-left">Deactivate</button>
                            <button @click="updateStatus(agent.id, 'suspended')"
                                class="block w-full p-1 md:px-1 md:py-1 hover:bg-gray-100 text-left">Suspend</button>

                            <hr>
                            <div class="bg-gray-100 p-1 md:px-1 md:py-1 text-base font-semibold text-gray-700">
                                Assign Authority
                            </div>
                            <button @click="openAssignModal(agent.id, 'farmer')"
                                class="block w-full p-1 md:px-1 md:py-1 hover:bg-gray-100 text-left">Assign Farmer</button>
                            <button @click="openAssignModal(agent.id, 'store_manager')"
                                class="block w-full p-1 md:px-1 md:py-1 hover:bg-gray-100 text-left">Assign Store
                                Manager</button>
                        </div>

                    </div>
                </div>
            </template>

            <!-- Pagination -->
            <div class="flex justify-center space-x-1 mt-2">
                <template x-for="link in pagination" :key="link.label">
                    <button x-html="link.label" @click.prevent="fetchAgents(link.url)"
                        :class="{ 'px-3 py-1 border rounded': true, 'bg-primary-green text-white': link.active }"
                        class="text-sm">
                    </button>
                </template>
            </div>
        </div>

        <!-- Assign Modal -->
        <div x-show="assignModal" x-cloak class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md p-2 md:p-3 rounded shadow">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold" x-text="modalTitle"></h2>
                    <button @click="assignModal=false" class="text-xl">✖</button>
                </div>
                <input x-model="modalInput" type="text" placeholder="Enter username…"
                    class="w-full border p-2 rounded mb-3">
                <button @click="submitAssignment()" class="w-full bg-primary-green text-white py-2 rounded">Assign</button>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function agentList() {
            return {
                loading: false,
                agents: [],
                pagination: [],
                divisions: [],
                districts: [],
                upazilas: [],
                unions: [],
                filters: {
                    division_id: '',
                    district_id: '',
                    upazila_id: '',
                    union_id: '',
                    search: ''
                },
                assignModal: false,
                modalTitle: '',
                modalInput: '',
                currentAgentId: null,
                assignType: '',

                init() {
                    this.fetchDivisions();
                    this.fetchAgents();
                },

                fetchDivisions() {
                    fetch('/api/divisions')
                        .then(r => r.json())
                        .then(data => this.divisions = data);
                },

                fetchDistricts() {
                    this.districts = [];
                    this.upazilas = [];
                    this.unions = [];
                    if (!this.filters.division_id) return;
                    fetch(`/api/districts/${this.filters.division_id}`)
                        .then(r => r.json())
                        .then(data => {
                            this.districts = data;
                            this.filters.district_id = '';
                            this.filters.upazila_id = '';
                            this.filters.union_id = '';
                            this.fetchAgents();
                        });
                },

                fetchUpazilas() {
                    this.upazilas = [];
                    this.unions = [];
                    if (!this.filters.district_id) return;
                    fetch(`/api/subdistricts/${this.filters.district_id}`)
                        .then(r => r.json())
                        .then(data => {
                            this.upazilas = data;
                            // Reset filters related to upazila
                            this.filters.upazila_id = '';
                            this.filters.union_id = '';
                            this.fetchAgents();
                        });
                },

                fetchUnions() {
                    this.unions = [];
                    if (!this.filters.upazila_id) return;
                    fetch(`/api/unions/${this.filters.upazila_id}`)
                        .then(r => r.json())
                        .then(data => {
                            this.unions = data;
                            this.filters.union_id = '';
                            this.fetchAgents();
                        });
                },

                fetchAgents(pageUrl = null) {
                    this.loading = true;
                    const url = pageUrl || `/admin/agents?` + new URLSearchParams(this.filters).toString();
                    fetch(url)
                        .then(r => r.json())
                        .then(json => {
                            this.agents = json.data;
                            this.pagination = json.links;
                            this.loading = false;
                        });
                },

                updateStatus(id, status) {
    fetch(`/admin/agent/status/${id}/${status}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json' // Make sure Content-Type is set if you're sending a body
        }
    })
    .then(response => response.json()) 
    .then(data => {
        if (data.message && data.message.success) {
            Swal.fire({
                title: 'Success!',
                text: data.message.success,
                icon: 'success',
                confirmButtonText: 'Okay'
            });
        } else if (data.message && data.message.error) {
            Swal.fire({
                title: 'Error!',
                text: data.message.error,
                icon: 'error',
                confirmButtonText: 'Try Again'
            });
        }
        
        this.fetchAgents();
    })
    .catch(error => {
        Swal.fire({
            title: 'Error!',
            text: 'Failed to update the status. Please try again.',
            icon: 'error',
            confirmButtonText: 'Try Again'
        });
    });
},

                openAssignModal(agentId, type) {
                    this.currentAgentId = agentId;
                    this.assignType = type;
                    this.modalTitle = type === 'farmer' ? 'Assign Farmer' : 'Assign Store Manager';
                    this.modalInput = '';
                    this.assignModal = true;
                },

                submitAssignment() {
                    fetch(`/admin/agent/assign/${this.currentAgentId}/${this.assignType}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                username: this.modalInput
                            })
                        })
                        .then(r => r.json())
                        .then(response => {
                            this.assignModal = false;

                            this.fetchAgents();
							this.assignModal=false;
                            if (response.message) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonText: 'Okay'
                                });
                            }else if(response.error){
								Swal.fire({
                                    title: 'Error!',
                                    text: response.error,
                                    icon: 'error',
                                    confirmButtonText: 'Okay'
                                });
							}else {
                                // In case no message key is present in response
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'An unexpected error occurred!',
                                    icon: 'error',
                                    confirmButtonText: 'Try Again'
                                });
                            }
                        })
                        .catch(error => {
                            // Handle fetch errors
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to assign the user. Please try again.',
                                icon: 'error',
                                confirmButtonText: 'Try Again'
                            });
                        });
                },

                resetFilters() {
                    this.filters.division_id = '';
                    this.filters.district_id = '';
                    this.filters.upazila_id = '';
                    this.filters.union_id = '';
                    this.filters.search = '';
                    this.fetchAgents();
                }
            }
        }
    </script>
@endpush
