<!-- Store Manager Product Edit Page -->
@extends('layouts.store-manager')
@push('styles')
    <style>
        trix-toolbar [data-trix-button-group="file-tools"],
        trix-toolbar [data-trix-button-group="history-tools"] {
            display: none !important;
        }
    </style>
@endpush
@section('content')
    <div x-data="productEditManager" x-init="init()" class="space-y-4 mb-20">
		<div class="bg-white p-1 md:p-2 rounded-lg shadow">
			<h2 class="text-base md:text-lg font-semibold text-gray-700 mb-4">Farmer Information (View Only)</h2>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
				<div>
					<label class="text-sm text-gray-600">Farmer Price</label>
					<div class="mt-1 p-2 w-full  bg-red-500 text-white border border-gray-300">
						<span x-text="product.farmer_price"></span>
					</div>
				</div>
				<div>
					<label class="text-sm text-gray-600">Farmer Unit</label>
					<div class="mt-1 p-2 w-full  bg-red-500 text-white border border-gray-300">
						<span x-text="product.farmer_unit"></span>
					</div>
				</div>
			</div>
		</div>
		
        <div class="bg-white p-1 sm:p-2 lg:p-4 rounded-lg shadow space-y-1 sm:space-y-2 lg:space-y-4">
            <h2 class="text-base lg:text-lg font-semibold text-gray-700 mb-4">Product Information ({{ $product->subcategory->name }})
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 md:gap-3 lg:gap-4">
                <div>
                    <label class="text-sm">Title</label>
                    <input type="text" x-model="form.title" class="mt-1 block px-2 py-1 w-full  border-gray-300 border">
                </div>
                <div>
                    <label class="text-sm">Slug</label>
                    <div class="flex gap-2">
                        <input type="text" x-model="form.slug" class="mt-1 px-2 py-1 block w-full border-gray-300 border">
                        <button type="button" @click="regenerateSlug"
                            class="mt-1 px-2  bg-action-button text-sm  py-1">Auto</button>
                    </div>
                </div>
                <div>
                    <label class="text-sm">Category</label>
                    <select x-model="form.category_id" id="category"
                        class="mt-1 px-2 py-1 block w-full border-gray-300 border"></select>
                </div>
                <div>
                    <label class="text-sm">Subcategory</label>
                    <select x-model="form.subcategory_id" id="subcategory"
                        class="mt-1 px-2 py-1 block w-full border-gray-300 border"></select>
                </div>
                <div>
                    <label class="text-sm">Tags (comma separated)</label>
                    <input type="text" x-model="form.tags" class="mt-1 px-2 py-1 block w-full border-gray-300 border">
                </div>
                <div>
                    <label class="text-sm">Special Badge</label>
                    <select x-model="form.special_badge" class="mt-1 px-2 py-1 block w-full border-gray-300 border">
                        <option value="">None</option>
                        <option value="new">New</option>
                        <option value="hot">Hot</option>
                        <option value="sales">Sales</option>
                        <option value="pre_order">Pre Order</option>
                    </select>
                </div>
                <div>
                    <div class="flex items-center gap-2 my-1">
                        <label class="text-sm font-medium text-gray-700">Featured Product?</label>

                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" x-model="form.is_featured" :checked="form.is_featured == 1"
                                class="sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-green-500 rounded-full peer peer-checked:bg-green-600 transition-all">
                            </div>
                            <div
                                class="absolute left-0.5 top-0.5 bg-white w-5 h-5 rounded-full shadow transition-all peer-checked:translate-x-full">
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="text-sm">Small Business Price</label>
                        <input type="number" x-model="form.sbusiness_price"
                            class="mt-1 block w-full px-2 py-1 border-gray-300 border">
                    </div>
                    <div>
                        <label class="text-sm">Small Business Unit</label>
                        <select x-model="form.sbusiness_unit" id="sbusiness_unit"
                            class="mt-1 block w-full px-2 py-1 border-gray-300 border"></select>
                    </div>
                    <div>
                        <label class="text-sm">Medium Business Price</label>
                        <input type="number" x-model="form.mbusiness_price"
                            class="mt-1 block w-full px-2 py-1 border-gray-300 border">
                    </div>
                    <div>
                        <label class="text-sm">Medium Business Unit</label>
                        <select x-model="form.mbusiness_unit" id="mbusiness_unit"
                            class="mt-1 block w-full px-2 py-1 border-gray-300 border"></select>
                    </div>
                    <div>
                        <label class="text-sm">MRP Price</label>
                        <input type="number" x-model="form.mrp_price" class="mt-1 px-2 py-1 block w-full border-gray-300 border">
                    </div>
                    <div>
                        <label class="text-sm">MRP Unit</label>
                        <select x-model="form.mrp_unit" id="mrp_unit"
                            class="mt-1 block w-full px-2 py-1 border-gray-300 border"></select>
                    </div>
                </div>
                <div>
                    <label class="text-sm">Description</label>
                    <input id="description" type="hidden" name="description" value="{!! $product->description !!}">
                    <trix-editor input="description" class="px-2 py-1 border"></trix-editor>
                </div>
            </div>
            <div class="bg-white p-2 rounded-lg shadow">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Product Images</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1">
                    <template x-for="(file, index) in product.files" :key="file.id">
                        <div class="relative  border overflow-hidden group">
                            <img :src="generateImageUrl(file.file_path)" class="object-cover w-full h-32 sm:h-48 lg:h-auto">
                            <div class="absolute top-1 right-1 space-x-1">
                                <button @click="setThumbnail(file.id)" class="bg-yellow-400 text-xs p-1 rounded"
                                    x-text="file.is_thumbnail ? 'Thumbnail' : 'Set'"></button>
                                <button @click="togglePublic(file.id)" class="bg-green-400 text-xs p-1 rounded"><span
                                        x-text="file.is_public ? 'Public' : 'Private'"></span></button>
                                <button @click="deleteImage(file.id)" class="bg-red-500 text-xs p-1 rounded">X</button>
                            </div>
                            <input x-model="file.caption" type="text" class="text-xs mt-1 p-1 w-full border-t"
                                placeholder="write caption of the image(optional)">
                        </div>
                    </template>
                </div>
            </div>
            <div class="text-center">
                <button @click="saveProduct" :disabled="saving"
                    class="mt-6 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50 flex items-center justify-center w-full max-w-[400px] mx-auto">
                    <template x-if="saving">
                        <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                    </template>
                    <span x-text="saving ? 'Saving...' : 'Save Product'"></span>
                </button>
            </div>
        </div>
	</div>
    @endsection
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/trix@1.3.1/dist/trix.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@1.3.1/dist/trix.css">
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('productEditManager', () => ({
                    product: @json($product),
                    form: {
                        title: @json($product->title),
                        slug: @json($product->slug),
                        category_id: @json($product->category_id),
                        subcategory_id: @json($product->subcategory_id),
                        tags: @json($product->tags),
                        special_badge: @json($product->special_badge),
                        is_featured: @json($product->featured),
                        farmer_price: @json($product->farmer_price),
                        farmer_unit: @json($product->farmer_unit),
                        sbusiness_price: @json($product->sbusiness_price),
                        sbusiness_unit: @json($product->sbusiness_unit),
                        mbusiness_price: @json($product->mbusiness_price),
                        mbusiness_unit: @json($product->mbusiness_unit),
                        mrp_price: @json($product->mrp_price),
                        mrp_unit: @json($product->mrp_unit),
                        description: @json($product->description)
                    },
                    saving: false,
                    init() {
                        this.initTomSelect('#category', '/api/categories/json');
                        this.initTomSelect('#subcategory', '/api/subcategories/json');
                        ['sbusiness_unit', 'mbusiness_unit', 'mrp_unit'].forEach(id => {
                            this.initTomSelect(`#${id}`, '/api/units/json');
                        });
                        const desc = document.querySelector('#description');
                        desc.value = this.form.description;
                        desc.dispatchEvent(new Event('input'));
                    },
                    initTomSelect(selector, url) {
                        if (document.querySelector(selector).tomselect) {
                            document.querySelector(selector).tomselect.destroy();
                        }
                        new TomSelect(selector, {
                            create: false,
                            valueField: 'id',
                            labelField: 'name',
                            searchField: 'name',
                            load: async (query, callback) => {
                                const res = await fetch(url);
                                const json = await res.json();
                                callback(json);
                            }
                        });
                    },
                    regenerateSlug() {
                        if (this.form.title) {
                            this.form.slug = this.form.title.toLowerCase().replace(/\s+/g, '-').replace(
                                /[^a-z0-9\-]/g, '');
                        }
                    },
                    generateImageUrl(path) {
                        return `${window.location.origin}/storage/${path.replace(/^\//, '')}`;
                    },
                    setThumbnail(id) {
                        this.product.files.forEach(file => file.is_thumbnail = file.id === id);
                    },
                    togglePublic(id) {
                        const file = this.product.files.find(f => f.id === id);
                        if (file) file.is_public = !file.is_public;
                    },
                    deleteImage(id) {
                        this.product.files = this.product.files.filter(f => f.id !== id);
                    },
                    async saveProduct() {
                        this.saving = true;
                        try {
                            this.form.description = document.querySelector('#description').value;
                            const payload = {
                                ...this.form,
                                thumbnail_id: this.product.files.find(f => f.is_thumbnail)?.id ||
                                    null,
                                images: this.product.files.map(f => ({
                                    id: f.id,
                                    caption: f.caption,
                                    is_public: f.is_public
                                }))
                            };
                            const response = await fetch(`/store-manager/products/${this.product.id}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify(payload)
                            });
                            const data = await response.json();
                            if (data.success) {
                                Swal.fire('Saved!', 'Product updated successfully.', 'success');
                            } else {
                                Swal.fire('Error', data.message || 'Something went wrong', 'error');
                            }
                        } catch (error) {
                            console.error(error);
                            Swal.fire('Error', 'An unexpected error occurred', 'error');
                        } finally {
                            this.saving = false;
                        }
                    }
                }))
            });
        </script>
    @endpush
