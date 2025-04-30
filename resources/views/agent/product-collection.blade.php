@extends('layouts.agent')

@section('content')
<div x-data="agentProductList({{ auth()->user()->agent?->id ?? 1 }})" class="p-1 sm:p-2 lg:p-4 mb-20">
    <h2 class="text-xl font-bold text-dark-brown mb-4">📦 Products Yet to Collect</h2>

    <div class="flex justify-end mb-4">
        <input type="text" x-model="searchTerm" @input.debounce.500="fetchProducts()"
               placeholder="Search farmer by name or phone..."
               class="border p-2 rounded w-full md:w-1/3">
    </div>

    <!-- Loader -->
    <div x-show="loading" class="text-center py-4 text-sm text-gray-500">Loading...</div>

    <!-- No Records -->
    <div x-show="!loading && products.length === 0" class="text-center text-sm text-gray-500">
        No product matched.
    </div>

    <!-- Products List -->
    <div x-show="!loading && products.length > 0" class="space-y-1 md:space-y-2 lg:space-y-4">
        <template x-for="product in products" :key="product.id">
            <div class="flex gap-1 md:gap-2 lg:gap-4 border p-1 md:p-2 lg:p-3 rounded shadow items-center justify-between bg-white">
                <div class="flex items-center gap-3">
                    <img :src="product.farmer_image" class="h-12 w-12 rounded-full object-cover border" alt="Farmer Image">
                    <div>
                        <div class="font-semibold text-xs sm:text-sm md:text-base" x-text="product.farmer_name"></div>
                        <div class="text-sm text-gray-500" x-text="'🌱 ' + product.subcategory_name + ' ⚖️ '+ product.stock +' '+product.unit + ' '"></div>
                        <div class="text-sm text-gray-500" x-text="'📅 Harvest: ' + product.harvest_date"></div>
						<div class="text-sm text-gray-500" x-text="'🪙 Price: ' + product.formatted_price"></div>
                    </div>
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"><i class="fas fa-ellipsis-h"></i></button>
                    <div x-show="open" @click.away="open = false"
                         class="absolute right-0 top-4 w-40 bg-white border shadow z-50 text-sm md:text-base">
                        <button @click="showFiles(product)"
                                class="w-full px-2 py-1 text-left hover:bg-gray-100">Files</button>
						<button @click="openCollectModal(product)" class="w-full px-2 py-1 text-left hover:bg-gray-100">Collect</button>
						<button @click="changeStage(product, 'no_demand')" class="w-full px-2 py-1 text-left hover:bg-gray-100">No Demand</button>
						<button @click="openHarvestModal(product)" class="w-full px-2 py-1 text-left hover:bg-gray-100">Change Harvest</button>
                    </div>
                </div>
            </div>
        </template>
        <div class="mt-4" x-html="paginationLinks"></div>
    </div>

    <!-- Files Modal -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-2xl -top-7 h-[92%] overflow-y-auto p-3 md:p-6 relative">
            <div class="flex justify-between items-center sticky top-0 bg-white z-10 pb-2">
                <h3 class="text-lg font-bold">📁 Product Files</h3>
                <button @click="closeModal" class="text-xl">❌</button>
            </div>
            <div class="grid grid-cols-2 gap-1 sm:gap-2 md:gap-3 mt-2">
                <template x-for="file in selectedProduct.files" :key="file.file_path">
                    <div>
                        <template x-if="file.type === 'image'">
                            <img :src="file.file_path" class="w-full h-40 object-cover rounded">
                        </template>
                        <template x-if="file.type === 'video'">
                            <video :src="file.file_path" controls class="w-full h-40 rounded"></video>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

	<!-- Collect Modal -->
    <div x-show="collectModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-xl p-4 rounded shadow">
            <div class="flex justify-between items-center mb-2">
                <h2 class="font-bold text-lg">📝 Fill carefully. This can't be undone.</h2>
                <button @click="closeModal">❌</button>
            </div>
            <div class="space-y-3">
                <input x-model="collectData.farmer_price" type="number" placeholder="Final Price (BDT)" class="w-full border p-2 rounded">
                <select x-ref="unitSelect" class="w-full border p-2 rounded"></select>
                <input x-model="collectData.stock" type="number" placeholder="Final Stock" class="w-full border p-2 rounded">
                <button @click="submitCollectForm" class="bg-green-600 text-white px-4 py-2 rounded w-full">Submit</button>
            </div>
        </div>
    </div>

    <!-- Harvest Date Modal -->
    <div x-show="harvestModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-xl p-4 rounded shadow">
            <div class="flex justify-between items-center mb-2">
                <h2 class="font-bold text-lg">📆 Change Harvest Date</h2>
                <button @click="closeModal">❌</button>
            </div>
            <div class="space-y-3">
                <input x-model="harvestData.date" type="date" class="w-full border p-2 rounded">
                <button @click="submitHarvestChange" class="bg-green-600 text-white px-4 py-2 rounded w-full">Update Date</button>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    function agentProductList(agentId) {
        return {
            products: [],
            paginationLinks: '',
            loading: false,
            modalOpen: false,
            selectedProduct: {},
            searchTerm: '',
			collectModal: false, collectData: {},
            harvestModal: false, harvestData: {},

            init() {
                this.fetchProducts();
				
            },

            fetchProducts(url = null) {
                this.loading = true;
                const query = `?search=${this.searchTerm}`;
                const fetchUrl = url || `/agent/products/${agentId}${query}`;

                fetch(fetchUrl)
                    .then(res => res.json())
                    .then(data => {
                        this.products = data.data || [];
                        this.renderPagination(data.links);
                        this.loading = false;
                    });
            },

            renderPagination(links) {
                let html = '';
                (links || []).forEach(link => {
                    if (link.url) {
                        html += `<a href='#' @click.prevent=\"fetchProducts('${link.url}')\" class='mx-1 px-3 py-1 border rounded ${link.active ? 'bg-green-200' : ''}'>${link.label}</a>`;
                    }
                });
                this.paginationLinks = html;
            },

            showFiles(product) {
                this.selectedProduct = product;
                this.modalOpen = true;
                document.body.classList.add('overflow-hidden');
            },

            closeModal() {
                this.modalOpen = false;
				this.collectModal = false;
				this.harvestModal= false;
                document.body.classList.remove('overflow-hidden');
            },
			openCollectModal(product) {
                this.collectData = {
                    id: product.id,
                    farmer_price: '',
                    farmer_unit: '',
                    stock: ''
                };
                this.collectModal = true;
                this.initUnitSelect();
				document.body.classList.add('overflow-hidden');
            },

            initUnitSelect() {
                fetch('/api/units/json')
                    .then(res => res.json())
                    .then(units => {
                        const el = this.$refs.unitSelect;
                        if (el.tomselect) el.tomselect.destroy();
                        const tom = new TomSelect(el, {
                            valueField: 'name', labelField: 'name', searchField: 'name',
                            options: units, placeholder: "Select Unit..."
                        });
                        el.addEventListener('change', () => this.collectData.farmer_unit = tom.getValue());
                    });
            },

            submitCollectForm() {
				document.body.classList.remove('overflow-hidden');
                fetch(`/agent/product/update/${agentId}/${this.collectData.id}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify(this.collectData)
                }).then(res => res.json()).then(data => {
                    Swal.fire({ icon: data.success ? 'success' : 'error', text: data.message });
                    if (data.success) {
                        this.collectModal = false;
                        this.fetchProducts();
                    }
                });
            },

            payToFarmer(product) {
                fetch(`/agent/pay/${agentId}/${product.farmer_id}/${product.id}`)
                    .then(res => res.json())
                    .then(data => Swal.fire({ icon: data.success ? 'success' : 'error', text: data.message }));
            },

            changeStage(product, stage) {
                fetch(`/agent/product/stage/${agentId}/${product.id}/${stage}`)
                    .then(res => res.json())
                    .then(data => {
                        Swal.fire({ icon: data.success ? 'success' : 'error', text: data.message });
                        if (data.success) this.fetchProducts();
                    });
            },

            openHarvestModal(product) {
                this.harvestData = { id: product.id, date: '' };
                this.harvestModal = true;
				document.body.classList.add('overflow-hidden');
            },

            submitHarvestChange() {
				document.body.classList.remove('overflow-hidden');
                fetch(`/agent/product/harvest-date/${agentId}/${this.harvestData.id}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ date: this.harvestData.date })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({ icon: data.success ? 'success' : 'error', text: data.message });
                    if (data.success) {
                        this.harvestModal = false;
                        this.fetchProducts();
                    }
                });
            },
			
        }
    }
</script>
@endsection
