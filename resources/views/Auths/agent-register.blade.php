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
    <div x-data="agentForm()" class="max-w-3xl mx-auto bg-card-background p-1 sm:p-4 xl:p-6 md:my-4 shadow-md">
        <h1 class="text-xl md:text-2xl font-bold text-dark-brown mb-2 mt-2">🧑‍💼 Agent Registration Form</h1>
        <p class="text-xs md:text-sm text-light-gray mb-6">
            📢 Our Agents help farmers by guiding them and collecting their products. Fill out your information carefully.
        </p>

        <form @submit.prevent="submitForm" enctype="multipart/form-data" class="space-y-1 sm:space-y-3 xl:space-y-5">
            <!-- Phone and Name -->
            <div class="md:flex md:gap-4">
                <div class="w-full">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">📱 Phone Number *</label>
                    <input type="text" x-model="form.phone" name="phone" maxlength="11"
                        placeholder="01707xxxxxx"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                    <small class="text-red-500" x-show="errors.phone" x-text="errors.phone"></small>
                </div>
                <div class="w-full mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">👤 Full Name *</label>
                    <input type="text" x-model="form.name" name="name" placeholder="Agent Name"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green">
                    <small class="text-red-500" x-show="errors.name" x-text="errors.name"></small>
                </div>
            </div>

            <!-- Address Info -->
            <div class="md:grid md:grid-cols-2 md:gap-4">
                <div>
                    <label class="block mb-1 font-medium text-sm text-dark-brown">📍 Division</label>
                    <select x-model="form.division" name="division" @change="fetchDistricts($event.target.value)"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
                        <option value="">Select</option>
                        <template x-for="d in divisions" :key="d.id">
                            <option :value="d.id" x-text="d.name"></option>
                        </template>
                    </select>
                    <small class="text-red-500" x-show="errors.division" x-text="errors.division"></small>
                </div>
                <div>
                    <label class="block mb-1 font-medium text-sm text-dark-brown">🏙️ District</label>
                    <select x-model="form.district" name="district" @change="fetchUpazilas($event.target.value)"
					required
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
                        <option value="">Select</option>
                        <template x-for="d in districts" :key="d.id">
                            <option :value="d.id" x-text="d.name"></option>
                        </template>
                    </select>
                </div>
            </div>
            <div class="md:grid md:grid-cols-2 md:gap-4">
                <div>
                    <label class="block mb-1 font-medium text-sm text-dark-brown">🏞️ Upazila</label>
                    <select x-model="form.upazila" name="upazila" @change="fetchUnions($event.target.value)"
					required
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
                        <option value="">Select</option>
                        <template x-for="u in upazilas" :key="u.id">
                            <option :value="u.id" x-text="u.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-medium text-sm text-dark-brown">🧭 Union</label>
                    <select x-model="form.union" name="union"
					required
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
                        <option value="">Select</option>
                        <template x-for="u in unions" :key="u.id">
                            <option :value="u.id" x-text="u.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <!-- Village and Hours -->
            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">🏡 Village *</label>
                <input type="text" x-model="form.village" name="village" placeholder="Village name"
                    class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
            </div>
            <div class="md:flex md:gap-4">
                <div class="w-full">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">⏰ Working Start Time *</label>
                    <input type="time" x-model="form.start_time" name="start_time"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
                </div>
                <div class="w-full mt-4 md:mt-0">
                    <label class="block mb-1 font-medium text-sm text-dark-brown">⏳ Working End Time *</label>
                    <input type="time" x-model="form.end_time" name="end_time"
                        class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray">
                </div>
            </div>

            <!-- Photo & Agreement -->
            <div>
                <label class="block mb-1 font-medium text-sm text-dark-brown">📸 Photo</label>
                <input type="file" name="image" @change="handlePhoto($event)"
                    class="block w-full text-sm text-dark-gray file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-action-button file:text-white file:bg-[#3B5A40] hover:cursor-pointer rounded">
            </div>
            <div>
                <label class="inline-flex items-start gap-2">
                    <input type="checkbox" x-model="form.agreement" class="mt-1">
                    <span class="text-sm text-dark-brown">I have read all the rules and conditions. I agree with them.</span>
                </label>
                <small class="text-red-500" x-show="errors.agreement">You must agree before submitting.</small>
            </div>

            <!-- Submit Button -->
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
    function agentForm() {
        return {
            form: {
                phone: '',
                name: '',
                division: '',
                district: '',
                upazila: '',
                union: '',
                village: '',
                start_time: '',
                end_time: '',
                photo: null,
                agreement: false
            },
            errors: {},
            divisions: [],
            districts: [],
            upazilas: [],
            unions: [],

            init() {
                fetch('/api/divisions')
                    .then(res => res.json())
                    .then(data => this.divisions = data);
            },

            fetchDistricts(id) {
                fetch(`/api/districts/${id}`)
                    .then(res => res.json())
                    .then(data => this.districts = data);
            },

            fetchUpazilas(id) {
                fetch(`/api/subdistricts/${id}`)
                    .then(res => res.json())
                    .then(data => this.upazilas = data);
            },

            fetchUnions(id) {
                fetch(`/api/unions/${id}`)
                    .then(res => res.json())
                    .then(data => this.unions = data);
            },

            handlePhoto(event) {
                this.form.photo = event.target.files[0];
            },

            submitForm() {
                this.errors = {};

                if (!/^(01[3-9]\d{8})$/.test(this.form.phone)) this.errors.phone = 'Invalid phone number';
                if (!this.form.name) this.errors.name = 'Name is required';
                if (!this.form.division) this.errors.division = 'Division is required';
                if (!this.form.village) this.errors.village = 'Village is required';
                if (!this.form.start_time) this.errors.start_time = 'Start time is required';
                if (!this.form.end_time) this.errors.end_time = 'End time is required';
                if (!this.form.agreement) this.errors.agreement = 'You must agree to continue';

                if (Object.keys(this.errors).length > 0) {
                    const first = Object.keys(this.errors)[0];
                    Swal.fire({ icon: 'error', text: this.errors[first], toast: true, position: 'top-end', timer: 3000, showConfirmButton: false });
                    return;
                }

                const formData = new FormData();
                for (const key in this.form) {
                    if (key === 'photo' && this.form[key]) {
                        formData.append('image', this.form[key]);
                    } else if (key !== 'photo') {
                        formData.append(key, this.form[key]);
                    }
                }

                fetch('/user/agent/register', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: res.message || 'Registration successful!', showConfirmButton: false, timer: 3000 });
                        setTimeout(() => window.location.href = '/', 1000);
                    } else if (res.errors) {
                        const firstKey = Object.keys(res.errors)[0];
                        const firstMessage = res.errors[firstKey][0];
                        Swal.fire({
                            icon: 'error',
                            text: firstMessage
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: res.message || res.error?.message || 'Something went wrong.'
                        });
                    }
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Submission failed.' });
                });
            }
        }
    }
</script>
@endpush
