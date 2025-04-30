@extends('layouts.home')

@push('styles')
    <style>
        .form-group {
            @apply flex flex-col mb-4 w-full;
        }

        @media(min-width: 768px) {
            .form-row {
                display: flex;
                gap: 1rem;
            }

            .form-row .form-group {
                flex: 1;
            }
        }
    </style>
@endpush

@section('content')
    <div x-data="smallBusinessForm()" class="max-w-3xl mx-auto bg-card-background p-1 sm:p-4 xl:p-6 md:my-4 shadow-md">
        <h1 class="text-xl md:text-2xl font-bold text-dark-brown mb-2 mt-2">🏪 Small Business Registration</h1>
        <p class="text-xs md:text-sm text-light-gray mb-6 flex items-center gap-1">
            📝 Please provide accurate details about your business. Our team will contact you if necessary.
        </p>

        <form @submit.prevent="submitForm" enctype="multipart/form-data" class="space-y-1 sm:space-y-3 xl:space-y-5">
            <div class="md:flex md:gap-4">
                <div class="w-full">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">📱 Phone Number *</label>
                    <input type="text" x-model="form.phone" name="phone" placeholder="01707xxxxxx" maxlength="11"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                    <small class="text-red-500" x-show="errors.phone" x-text="errors.phone"></small>
                </div>
                <div class="w-full mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">👤 Full Name *</label>
                    <input type="text" x-model="form.name" name="name" placeholder="Owner Name"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                    <small class="text-red-500" x-show="errors.name" x-text="errors.name"></small>
                </div>
            </div>

            <div class="md:flex md:gap-4">
                <div class="w-full">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">📍 Division</label>
                    <select x-model="form.division" name="division" @change="fetchDistricts($event.target.value)"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                        <option value="">Select</option>
                        <template x-for="division in divisions" :key="division.id">
                            <option :value="division.id" x-text="division.name"></option>
                        </template>
                    </select>
                    <small class="text-red-500" x-show="errors.division" x-text="errors.division"></small>
                </div>
                <div class="w-full mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">🏙️ District</label>
                    <select x-model="form.district" name="district" @change="fetchUpazilas($event.target.value)"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                        <option value="">Select</option>
                        <template x-for="district in districts" :key="district.id">
                            <option :value="district.id" x-text="district.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="md:flex md:gap-4">
                <div class="w-full">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">🏞️ Upazila</label>
                    <select x-model="form.upazila" name="upazila" @change="fetchUnions($event.target.value)"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                        <option value="">Select</option>
                        <template x-for="upazila in upazilas" :key="upazila.id">
                            <option :value="upazila.id" x-text="upazila.name"></option>
                        </template>
                    </select>
                </div>
                <div class="w-full mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">🧭 Union</label>
                    <select x-model="form.union" name="union"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                        <option value="">Select</option>
                        <template x-for="union in unions" :key="union.id">
                            <option :value="union.id" x-text="union.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">📌 Address *</label>
                <input type="text" x-model="form.address" name="address" placeholder="Street/Area name"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
            </div>

            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">🆔 NID Number *</label>
                <input type="text" x-model="form.nid" name="nid" placeholder="Enter NID number"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                <small class="text-red-500" x-show="errors.nid" x-text="errors.nid"></small>
            </div>

            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">🛒 Desired Products</label>
                <select x-ref="subcategorySelect" name="subcategories[]" x-model="form.subcategories" multiple
                    class="w-full border p-2 rounded bg-secondary-beige">
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">📸 Photo</label>
                <input type="file" name="image" @change="handlePhoto($event)"
                    class="block w-full text-sm text-dark-gray file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-action-button file:text-white file:bg-[#3B5A40] hover:cursor-pointer rounded">
            </div>

            <div class="flex items-center space-x-2">
                <input type="checkbox" x-model="form.agreement" id="agreement" class="w-4 h-4">
                <label for="agreement" class="text-sm text-dark-gray">I have read and understood the rules and conditions
                    and I agree to them.</label>
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="w-full md:w-auto px-6 py-3 md:rounded-lg bg-action-button text-white font-semibold text-base hover:bg-[#3B5A40]">
                    Submit
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function smallBusinessForm() {
            return {
                form: {
                    phone: '',
                    name: '',
                    division: '',
                    district: '',
                    upazila: '',
                    union: '',
                    address: '',
                    nid: '',
                    photo: null,
                    subcategories: []
                },
                errors: {},
                divisions: [],
                districts: [],
                upazilas: [],
                unions: [],

                init() {
                    const saved = localStorage.getItem('small_business_form');
                    if (saved) this.form = {
                        ...this.form,
                        ...JSON.parse(saved)
                    };

                    this.$watch('form', value => {
                        const copy = {
                            ...value
                        };
                        delete copy.photo;
                        localStorage.setItem('small_business_form', JSON.stringify(copy));
                    });

                    fetch('/api/divisions').then(res => res.json()).then(data => this.divisions = data);
                    if (this.form.division) this.fetchDistricts(this.form.division, true);
                    if (this.form.district) this.fetchUpazilas(this.form.district, true);
                    if (this.form.upazila) this.fetchUnions(this.form.upazila, true);

                    this.initSubcategorySelect();
                },

                initSubcategorySelect() {
                    fetch('/api/subcategories/json').then(res => res.json()).then(data => {
                        const el = this.$refs.subcategorySelect;
                        if (el.tomselect) el.tomselect.destroy();

                        const tom = new TomSelect(el, {
                            maxItems: null,
                            valueField: 'id',
                            labelField: 'name',
                            searchField: 'name',
                            plugins: ['remove_button'],
                            placeholder: "Select desired products...",
                            options: data
                        });

                        this.$nextTick(() => tom.setValue(this.form.subcategories));

                        el.addEventListener('change', () => this.form.subcategories = tom.getValue());
                    });
                },

                fetchDistricts(val = this.form.division, isInit = false) {
                    fetch(`/api/districts/${val}`).then(res => res.json()).then(data => {
                        this.districts = data;
                        if (!isInit) this.form.district = '';
                    });
                },

                fetchUpazilas(val = this.form.district, isInit = false) {
                    fetch(`/api/subdistricts/${val}`).then(res => res.json()).then(data => {
                        this.upazilas = data;
                        if (!isInit) this.form.upazila = '';
                    });
                },

                fetchUnions(val = this.form.upazila, isInit = false) {
                    fetch(`/api/unions/${val}`).then(res => res.json()).then(data => {
                        this.unions = data;
                        if (!isInit) this.form.union = '';
                    });
                },

                handlePhoto(event) {
                    this.form.photo = event.target.files[0];
                },

                submitForm() {
                    this.errors = {};
                    if (!/^(01[3-9]\d{8})$/.test(this.form.phone)) this.errors.phone = 'Invalid phone number';
                    if (!this.form.name) this.errors.name = 'Name is required';
                    if (!this.form.division) this.errors.division = 'Division is required';
                    if (!this.form.nid) this.errors.nid = 'NID is required';
                    if (!this.form.address) this.errors.address = 'Address is required';
                    if (!this.form.agreement) this.errors.agreement = 'You must agree to the rules and conditions';

                    if (Object.keys(this.errors).length > 0) {
                        const firstField = Object.keys(this.errors)[0];
                        Swal.fire({
                            icon: 'error',
                            text: this.errors[firstField],
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                        this.$nextTick(() => {
                            const el = document.querySelector(`[x-model="form.${firstField}"]`) || document
                                .getElementById(firstField);
                            if (el) {
                                el.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'center'
                                });
                                el.focus();
                            }
                        });
                        return;
                    }

                    const formData = new FormData();
                    for (const [key, val] of Object.entries(this.form)) {
                        if (key === 'subcategories') {
                            val.forEach(v => formData.append('subcategories[]', v));
                        } else if (key === 'photo' && val) {
                            formData.append('image', val);
                        } else if (key !== 'photo') {
                            formData.append(key, val);
                        }
                    }

                    fetch('/user/small-business/register', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {
                                localStorage.removeItem('small_business_form');
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: res.message || 'Registration successful!',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true
                                });
                                setTimeout(() => window.location.href = '/', 1000);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops!',
                                    text: res.message || 'Something went wrong. Please try again.'
                                });
                            }
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Unable to submit the form.'
                            });
                        });
                }
            }
        }
    </script>
@endpush
