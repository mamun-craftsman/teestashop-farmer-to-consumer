@extends('layouts.farmer')

@section('content')
<div x-data="productForm()" class="max-w-3xl mx-auto bg-white shadow rounded p-2 sm:p-6 my-2">
    <h2 class="text-xl font-bold text-dark-brown mb-4">➕ Sell a Product</h2>

    <form @submit.prevent="submitProduct" enctype="multipart/form-data" class="space-y-2 md:space-y-4">
        <!-- Subcategory -->
        <div class="flex flex-col">
            <label class="mb-1 font-medium text-sm text-dark-brown">🧺 I will sell</label>
            <select x-ref="subcategorySelect" name="subcategory_id" x-model="form.subcategory_id"
                    class="w-full px-2 py-1 md:px-3 md:py-2 rounded border bg-secondary-beige">
                <option value="">Select</option>
                <!-- Options will be loaded via Tom Select -->
            </select>
        </div>

        <!-- Price, Unit, Stock -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 md:gap-3">
            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">💰 Price</label>
                <input type="number" step="0.01" x-model="form.price" class="w-full px-2 py-1 md:px-3 md:py-2 rounded border bg-secondary-beige">
            </div>
            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">📦 Unit</label>
                <select x-ref="unitSelect" name="unit" x-model="form.unit"
                        class="w-full px-2 py-1 rounded border bg-secondary-beige">
                    <option value="">Select unit...</option>
                </select>
            </div>
            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">🔢 Stock</label>
                <input type="number" x-model="form.stock" class="w-full px-2 py-1 md:px-3 md:py-2 rounded border bg-secondary-beige">
            </div>
        </div>

        <!-- Harvest Date -->
        <div class="flex flex-col">
            <label class="mb-1 font-medium text-sm text-dark-brown">🌾 I can provide at</label>
            <input type="date" x-model="form.harvest_date" class="w-full px-2 py-1 md:px-3 md:py-2 rounded border bg-secondary-beige">
        </div>

        <!-- Media Upload -->
        <div class="flex flex-col">
            <label class="mb-1 font-medium text-sm text-dark-brown">📸 Select 2-3 Photos or videos</label>
            <input type="file" multiple accept="image/*,video/*" @change="handleFiles($event)"
                   class="w-full rounded border bg-secondary-beige file:bg-green-500 file:px-3 file:py-2">

            <!-- Previews -->
            <div class="grid grid-cols-3 gap-3 mt-3">
                <template x-for="(file, index) in previews" :key="index">
                    <div class="relative group">
                        <template x-if="file.type.includes('image')">
                            <img :src="file.url" class="w-full h-24 object-cover rounded border">
                        </template>
                        <template x-if="file.type.includes('video')">
                            <video :src="file.url" class="w-full h-24 object-cover rounded border" controls></video>
                        </template>
                        <button type="button" @click="removeFile(index)"
                                class="absolute top-0 right-0 bg-red-500 text-white text-xs px-1 rounded-bl">✖</button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Submit -->
        <div class="pt-4 mb-12">
            <button type="submit"
                    class="w-full px-6 py-3 md:rounded-lg bg-action-button text-white font-semibold text-base hover:bg-[#3B5A40]">
                ✅ Submit Product
            </button>
        </div>
    </form>
</div>

<script>
    function productForm() {
        return {
            form: {
                subcategory_id: '',
                price: '',
                unit: '',
                stock: '',
                harvest_date: '',
                media: []
            },
            previews: [],

            init() {
                fetch('/api/subcategories/json')
                    .then(res => res.json())
                    .then(data => {
                        const el = this.$refs.subcategorySelect;
                        if (el.tomselect) el.tomselect.destroy();

                        const tom = new TomSelect(el, {
                            maxItems: 1,
                            valueField: 'id',
                            labelField: 'name',
                            searchField: 'name',
                            placeholder: "Search product type...",
                            options: data
                        });

                        el.addEventListener('change', () => this.form.subcategory_id = tom.getValue());
                    });
					
					fetch('/api/units/json')
                    .then(res => res.json())
                    .then(data => {
                        const unitEl = this.$refs.unitSelect;
                        if (unitEl.tomselect) unitEl.tomselect.destroy();
                        const tom = new TomSelect(unitEl, {
                            maxItems: 1,
                            valueField: 'name',
                            labelField: 'name',
                            searchField: 'name',
                            placeholder: "Select or search unit...",
                            options: data
                        });
                        unitEl.addEventListener('change', () => this.form.unit = tom.getValue());
                    });
            },

            handleFiles(e) {
                this.form.media = Array.from(e.target.files);
                this.previews = this.form.media.map(file => ({
                    url: URL.createObjectURL(file),
                    type: file.type
                }));
            },

            removeFile(index) {
                this.form.media.splice(index, 1);
                this.previews.splice(index, 1);
            },

            submitProduct() {
                const formData = new FormData();
                for (const [key, value] of Object.entries(this.form)) {
                    if (key === 'media') {
                        value.forEach(file => formData.append('media[]', file));
                    } else {
                        formData.append(key, value);
                    }
                }

                fetch('/farmer/product/store', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire({ toast: true, icon: 'success', title: res.message || 'Product added successfully', showConfirmButton: false, timer: 3000, position: 'top-end' });
                            setTimeout(() => window.location.href = '/farmer/products', 1000);
                        } else {
                            Swal.fire({ icon: 'error', title: 'Oops!', text: res.message || 'Something went wrong.' });
                        }
                    })
                    .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Submission failed.' }));
            }
        }
    }
</script>
@endsection