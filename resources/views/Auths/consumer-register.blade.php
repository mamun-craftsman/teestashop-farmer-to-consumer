@extends('layouts.home')

@push('styles')
    <style>
        .form-group {@apply flex flex-col mb-4 w-full;}
        @media(min-width: 768px) {
            .form-row {display: flex; gap: 1rem;}
            .form-row .form-group {flex: 1;}
        }
    </style>
@endpush

@section('content')
<div x-data="consumerForm()" class="max-w-3xl mx-auto bg-card-background p-1 sm:p-4 xl:p-6 md:my-4 shadow-md">
    <h1 class="text-xl md:text-2xl font-bold text-dark-brown mb-2 mt-2">👥 Consumer Registration</h1>
    <p class="text-xs md:text-sm text-light-gray mb-6 flex items-center gap-1">
        📝 Please provide either your phone number or email address so we can identify you properly.
    </p>

    <form @submit.prevent="submitForm" enctype="multipart/form-data" class="space-y-1 sm:space-y-3 xl:space-y-5">
        <div class="form-row">
            <div class="form-group">
                <label class="text-sm text-dark-brown">👤 Full Name *</label>
                <input type="text" x-model="form.name" name="name" placeholder="Full Name"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
                <small class="text-red-500" x-show="errors.name" x-text="errors.name"></small>
            </div>
            <div class="form-group">
                <label class="text-sm text-dark-brown">📱 Phone</label>
                <input type="text" x-model="form.phone" name="phone" placeholder="Optional"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
            </div>
        </div>

        <div class="form-group">
            <label class="text-sm text-dark-brown">✉️ Email</label>
            <input type="email" x-model="form.email" name="email" placeholder="Optional"
                class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="text-sm text-dark-brown">📍 Division</label>
                <select x-model="form.division" @change="fetchDistricts($event.target.value)"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
                    <option value="">Select</option>
                    <template x-for="division in divisions" :key="division.id">
                        <option :value="division.id" x-text="division.name"></option>
                    </template>
                </select>
            </div>
            <div class="form-group">
                <label class="text-sm text-dark-brown">🏙️ District</label>
                <select x-model="form.district" @change="fetchUpazilas($event.target.value)"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
                    <option value="">Select</option>
                    <template x-for="district in districts" :key="district.id">
                        <option :value="district.id" x-text="district.name"></option>
                    </template>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="text-sm text-dark-brown">🏞️ Upazila</label>
                <select x-model="form.upazila" @change="fetchUnions($event.target.value)"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
                    <option value="">Select</option>
                    <template x-for="upazila in upazilas" :key="upazila.id">
                        <option :value="upazila.id" x-text="upazila.name"></option>
                    </template>
                </select>
            </div>
            <div class="form-group">
                <label class="text-sm text-dark-brown">🧭 Union</label>
                <select x-model="form.union"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:ring-2 focus:ring-primary-green">
                    <option value="">Select</option>
                    <template x-for="union in unions" :key="union.id">
                        <option :value="union.id" x-text="union.name"></option>
                    </template>
                </select>
            </div>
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
function consumerForm() {
    return {
        form: {
            name: '', phone: '', email: '', division: '', district: '', upazila: '', union: ''
        },
        errors: {},
        divisions: [], districts: [], upazilas: [], unions: [],

        init() {
            fetch('/api/divisions').then(res => res.json()).then(data => this.divisions = data);
        },

        fetchDistricts(val) {
            fetch(`/api/districts/${val}`).then(res => res.json()).then(data => {
                this.districts = data;
                this.form.district = '';
            });
        },

        fetchUpazilas(val) {
            fetch(`/api/subdistricts/${val}`).then(res => res.json()).then(data => {
                this.upazilas = data;
                this.form.upazila = '';
            });
        },

        fetchUnions(val) {
            fetch(`/api/unions/${val}`).then(res => res.json()).then(data => {
                this.unions = data;
                this.form.union = '';
            });
        },

        submitForm() {
            this.errors = {};
            if (!this.form.phone && !this.form.email) {
                this.errors.phone = 'Phone or Email is required';
                this.errors.email = 'Phone or Email is required';
            }
            if (!this.form.name) this.errors.name = 'Name is required';
            if (!this.form.division) this.errors.division = 'Division is required';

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
                    const el = document.querySelector(`[x-model="form.${firstField}"]`);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        el.focus();
                    }
                });
                return;
            }

            const formData = new FormData();
            for (const [key, val] of Object.entries(this.form)) {
                formData.append(key, val);
            }

            fetch('/user/consumer/register', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Registration successful!', showConfirmButton: false, timer: 3000 });
                    setTimeout(() => window.location.href = '/', 1000);
                } else {
                    Swal.fire({ icon: 'error', title: 'Oops!', text: res.message || 'Something went wrong.' });
                }
            })
            .catch(() => {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to submit the form.' });
            });
        }
    }
}
</script>
@endpush
