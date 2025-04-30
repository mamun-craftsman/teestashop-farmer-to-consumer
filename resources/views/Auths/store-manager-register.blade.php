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
<div x-data="storeManagerForm()" class="max-w-3xl mx-auto bg-card-background p-1 sm:p-4 xl:p-6 md:my-4 shadow-md">
    <h1 class="text-xl md:text-2xl font-bold text-dark-brown mb-2 mt-2">🏬 Store Manager Registration</h1>
    <p class="text-xs md:text-sm text-light-gray mb-6 flex items-center gap-1">
        📝 Please fill out the form accurately. Our team will verify your information.
    </p>

    <form @submit.prevent="submitForm" enctype="multipart/form-data" class="space-y-1 sm:space-y-3 xl:space-y-5">
        <div class="form-row">
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">👤 Full Name</label>
                <input type="text" x-model="form.name" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
                <small class="text-red-500" x-show="errors.name" x-text="errors.name"></small>
            </div>
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">📱 Phone Number</label>
                <input type="text" x-model="form.phone" maxlength="11" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
                <small class="text-red-500" x-show="errors.phone" x-text="errors.phone"></small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">📍 Division</label>
                <select x-model="form.division" @change="fetchDistricts($event.target.value)" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
                    <option value="">Select</option>
                    <template x-for="d in divisions" :key="d.id">
                        <option :value="d.id" x-text="d.name"></option>
                    </template>
                </select>
                <small class="text-red-500" x-show="errors.division" x-text="errors.division"></small>
            </div>
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">🏙️ District</label>
                <select x-model="form.district" @change="fetchUpazilas($event.target.value)" class="w-full p-2 rounded bg-secondary-beige border border-light-gray" required>
                    <option value="">Select</option>
                    <template x-for="d in districts" :key="d.id">
                        <option :value="d.id" x-text="d.name"></option>
                    </template>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">🏞️ Upazila</label>
                <select x-model="form.upazila" @change="fetchUnions($event.target.value)" class="w-full p-2 rounded bg-secondary-beige border border-light-gray" required>
                    <option value="">Select</option>
                    <template x-for="u in upazilas" :key="u.id">
                        <option :value="u.id" x-text="u.name"></option>
                    </template>
                </select>
            </div>
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">🧭 Union</label>
                <select x-model="form.union" class="w-full p-2 rounded bg-secondary-beige border border-light-gray" required>
                    <option value="">Select</option>
                    <template x-for="u in unions" :key="u.id">
                        <option :value="u.id" x-text="u.name"></option>
                    </template>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="mb-1 font-medium text-sm text-dark-brown">🏡 Village</label>
            <input type="text" x-model="form.village" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
        </div>

        <div class="form-group">
            <label class="mb-1 font-medium text-sm text-dark-brown">🆔 NID Number</label>
            <input type="text" x-model="form.nid" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
            <small class="text-red-500" x-show="errors.nid" x-text="errors.nid"></small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">🕑 Working Start Time</label>
                <input type="time" x-model="form.start_time" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
            </div>
            <div class="form-group">
                <label class="mb-1 font-medium text-sm text-dark-brown">🕓 Working End Time</label>
                <input type="time" x-model="form.end_time" class="w-full p-2 rounded bg-secondary-beige border border-light-gray">
            </div>
        </div>

        <div class="form-group">
            <label class="flex items-start gap-2">
                <input type="checkbox" x-model="form.agreement" class="mt-1">
                <span class="text-sm text-dark-brown">I have read all the rules and conditions. And I agree with them.</span>
            </label>
            <small class="text-red-500" x-show="errors.agreement" x-text="errors.agreement"></small>
        </div>

        <div class="form-group">
            <label class="mb-1 font-medium text-sm text-dark-brown">📸 Photo</label>
            <input type="file" @change="handlePhoto($event)" class="block w-full text-sm text-dark-gray file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-action-button file:text-white rounded file:bg-green-800">
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full md:w-auto px-6 py-3 md:rounded-lg bg-action-button text-white font-semibold text-base hover:bg-[#3B5A40]">
                Register
            </button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
    function storeManagerForm() {
        return {
            form: {
                phone: '', name: '', division: '', district: '', upazila: '', union: '', village: '',
                nid: '', start_time: '', end_time: '', photo: null, agreement: false
            },
            errors: {},
            divisions: [], districts: [], upazilas: [], unions: [],

            init() {
                fetch('/api/divisions').then(res => res.json()).then(data => this.divisions = data);
                if (this.form.division) this.fetchDistricts(this.form.division, true);
                if (this.form.district) this.fetchUpazilas(this.form.district, true);
                if (this.form.upazila) this.fetchUnions(this.form.upazila, true);
            },

            fetchDistricts(val, isInit = false) {
                fetch(`/api/districts/${val}`).then(res => res.json()).then(data => {
                    this.districts = data;
                    if (!isInit) this.form.district = '';
                });
            },

            fetchUpazilas(val, isInit = false) {
                fetch(`/api/subdistricts/${val}`).then(res => res.json()).then(data => {
                    this.upazilas = data;
                    if (!isInit) this.form.upazila = '';
                });
            },

            fetchUnions(val, isInit = false) {
                fetch(`/api/unions/${val}`).then(res => res.json()).then(data => {
                    this.unions = data;
                    if (!isInit) this.form.union = '';
                });
            },

            handlePhoto(e) {
                this.form.photo = e.target.files[0];
            },

            submitForm() {
                this.errors = {};

                // Simple client-side validation
                if (!/^(01[3-9]\d{8})$/.test(this.form.phone)) this.errors.phone = 'Invalid phone number';
                if (!this.form.name) this.errors.name = 'Name is required';
                if (!this.form.division) this.errors.division = 'Division is required';
                if (!this.form.village) this.errors.village = 'Village is required';
                if (!this.form.nid) this.errors.nid = 'NID is required';
                if (!this.form.start_time) this.errors.start_time = 'Start time is required';
                if (!this.form.end_time) this.errors.end_time = 'End time is required';
                if (!this.form.agreement) this.errors.agreement = 'You must accept the terms';

                if (Object.keys(this.errors).length > 0) {
                    const first = Object.keys(this.errors)[0];
                    Swal.fire({
                        icon: 'error',
                        text: this.errors[first],
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    this.$nextTick(() => {
                        const el = document.querySelector(`[x-model="form.${first}"]`);
                        if (el) {
                            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            el.focus();
                        }
                    });
                    return;
                }

                const formData = new FormData();
                for (const [key, val] of Object.entries(this.form)) {
                    if (key === 'photo' && val) {
                        formData.append('image', val);
                    } else if (typeof val !== 'object') {
                        formData.append(key, val);
                    }
                }

                fetch('/user/store-manager/register', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: res.message || 'Registration successful!',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                        setTimeout(() => window.location.href = '/', 1000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: res.message || 'Something went wrong.'
                        });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Form submission failed.' });
                });
            }
        }
    }
</script>
@endpush

