@extends('layouts.home')
@push('styles')
  <style>
    .swal2-container{
      padding: 0;
      margin: 0;
    }
    .swal2-html-container{
      padding:5px;
    }
    .swal2-title{
      font-size: 13px;
      font-weight: bolder;
    }
    
    .input {
      width: 100%;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      border: 2px solid #e5e7eb;
      background-color: #ffffff;
      font-size: 0.875rem;
      outline: none;
      transition: all 0.2s;
    }
    
    .input:focus {
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
    }
    
    .input:disabled {
      background-color: #f9fafb;
      cursor: not-allowed;
      opacity: 0.6;
    }
    
    .profile-image-wrapper {
      position: relative;
      display: inline-block;
    }
    
    .profile-image-wrapper:hover .image-overlay {
      opacity: 1;
    }
    
    .image-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 0.25rem;
      opacity: 0;
      transition: opacity 0.3s;
      cursor: pointer;
    }

    .upload-spinner {
      border: 3px solid rgba(255,255,255,0.3);
      border-top: 3px solid white;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Mobile optimizations */
    @media (max-width: 640px) {
      .input {
        font-size: 16px; /* Prevents zoom on iOS */
      }
    }
  </style>
@endpush

@section('content')
<div x-data="profilePage" x-init="init()" class="max-w-4xl mx-auto px-3 py-4 sm:px-4 sm:py-6 space-y-4 sm:space-y-6 mb-20">

    <!-- Tabs & Logout -->
    <div class="flex flex-wrap gap-2 items-center justify-between">
        <div class="flex gap-2 overflow-x-auto flex-1 pb-1">
            <template x-for="tab in tabs" :key="tab">
                <button @click="changeTab(tab)"
                    :class="{'bg-primary-green text-white shadow-md': currentTab == tab, 'bg-gray-100 text-gray-600 hover:bg-gray-200': currentTab != tab}"
                    class="px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg text-xs sm:text-sm font-semibold whitespace-nowrap transition-all">
                    <span x-text="tab"></span>
                </button>
            </template>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
            @csrf
            <button type="submit"
                class="px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-red-500 hover:bg-red-600 text-white text-xs sm:text-sm font-semibold whitespace-nowrap transition shadow-sm">
                Logout
            </button>
        </form>
    </div>

    <!-- Update Profile Tab -->
    <div x-show="currentTab == 'Update Profile'" class="bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-lg space-y-6">
        
        <!-- Profile Header -->
        <div class="flex flex-col items-center gap-4 pb-6 border-b">
            <div class="profile-image-wrapper">
                <img :src="user.image_url" class="h-24 w-24 sm:h-28 sm:w-28 rounded-full object-cover border-4 border-primary-green shadow-md" alt="Profile">
                <label for="imageUpload" class="image-overlay">
                    <div x-show="!uploadingPhoto">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <p class="text-[10px] text-white font-medium">Edit Photo</p>
                    </div>
                    <div x-show="uploadingPhoto" class="upload-spinner"></div>
                </label>
                <input id="imageUpload" type="file" @change="handleImageUpload($event)" accept="image/*" class="hidden">
            </div>
            
            <div class="text-center">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800" x-text="user.name"></h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1" x-text="user.phone ? user.phone : (user.email ?? 'No Contact Info')"></p>
                <span class="inline-block mt-2 px-3 py-1 bg-primary-green/10 text-primary-green rounded-full text-xs font-semibold uppercase" x-text="role"></span>
            </div>
        </div>

        <!-- Profile Form -->
        <form @submit.prevent="updateProfile" class="space-y-6">
            
            <!-- Personal Information -->
            <div class="border-b pb-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" x-model="form.name" placeholder="Enter your name" required class="input">
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input type="text" x-model="form.phone" placeholder="01XXXXXXXXX" maxlength="11" required class="input">
                    </div>
                </div>
            </div>

            <!-- Location Details -->
            <div class="border-b pb-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Location Details</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Division *</label>
                        <select x-model="form.division_id" @change="onDivisionChange" required class="input">
                            <option value="">Select Division</option>
                            <template x-for="division in divisions" :key="division.id">
                                <option :value="division.id" x-text="division.name" :selected="form.division_id == division.id"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">District *</label>
                        <select x-model="form.district_id" @change="onDistrictChange" :disabled="!form.division_id || loadingDistricts" required class="input">
                            <option value="">
                                <span x-show="loadingDistricts">Loading...</span>
                                <span x-show="!loadingDistricts">Select District</span>
                            </option>
                            <template x-for="district in districts" :key="district.id">
                                <option :value="district.id" x-text="district.name" :selected="form.district_id == district.id"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Upazila *</label>
                        <select x-model="form.upazila_id" @change="onUpazilaChange" :disabled="!form.district_id || loadingUpazilas" required class="input">
                            <option value="">
                                <span x-show="loadingUpazilas">Loading...</span>
                                <span x-show="!loadingUpazilas">Select Upazila</span>
                            </option>
                            <template x-for="upazila in upazilas" :key="upazila.id">
                                <option :value="upazila.id" x-text="upazila.name" :selected="form.upazila_id == upazila.id"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Union *</label>
                        <select x-model="form.union_id" :disabled="!form.upazila_id || loadingUnions" required class="input">
                            <option value="">
                                <span x-show="loadingUnions">Loading...</span>
                                <span x-show="!loadingUnions">Select Union</span>
                            </option>
                            <template x-for="union in unions" :key="union.id">
                                <option :value="union.id" x-text="union.name" :selected="form.union_id == union.id"></option>
                            </template>
                        </select>
                    </div>

                    <template x-if="role != 'consumer'">
                        <div class="sm:col-span-2">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Business Address</label>
                            <input type="text" x-model="form.address" placeholder="Street address, landmark" class="input">
                        </div>
                    </template>
                </div>
            </div>

            <!-- Security -->
            <div class="border-b pb-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Security (Optional)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Current Password</label>
                        <input type="password" x-model="form.current_password" placeholder="Enter current password" class="input">
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">New Password</label>
                        <input type="password" x-model="form.new_password" placeholder="Enter new password" :disabled="!form.current_password" class="input">
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Leave blank to keep current password</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                <button type="button" @click="fetchProfile" class="w-full sm:w-auto px-5 py-2.5 border-2 border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-50 transition">
                    Reset
                </button>
                <button type="submit" :disabled="updating" class="w-full sm:w-auto px-6 py-2.5 bg-primary-green hover:bg-green-700 text-white text-sm font-semibold rounded-lg shadow-md transition disabled:opacity-60 disabled:cursor-not-allowed">
                    <span x-show="!updating">Save Changes</span>
                    <span x-show="updating">Saving...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Current Orders Tab -->
    <div x-show="currentTab == 'Current Orders'" class="space-y-3">
        <template x-if="loadingOrders">
            <div class="flex justify-center p-12 sm:p-16">
                <div class="animate-spin h-10 w-10 sm:h-12 sm:w-12 border-4 border-primary-green border-t-transparent rounded-full"></div>
            </div>
        </template>

        <template x-if="!loadingOrders && currentOrders.length === 0">
            <div class="flex flex-col items-center justify-center bg-white rounded-xl shadow-lg p-12 sm:p-16 text-gray-400">
                <svg class="w-16 h-16 sm:w-20 sm:h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <p class="text-base sm:text-lg font-medium">No Active Orders</p>
                <p class="text-xs sm:text-sm mt-1">Your current orders will appear here</p>
            </div>
        </template>

        <template x-for="order in currentOrders" :key="order.id">
            <div class="bg-white p-4 sm:p-5 rounded-xl shadow-md hover:shadow-lg transition">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                    <div class="flex-1 w-full">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm sm:text-base font-bold text-gray-800">Order #<span x-text="order.order_number"></span></span>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full capitalize" x-text="order.status"></span>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-500" x-text="new Date(order.created_at).toLocaleDateString('en-GB')"></p>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto justify-between sm:justify-end">
                        <span class="text-base sm:text-lg font-bold text-primary-green">৳<span x-text="order.total"></span></span>
                        <div class="flex items-center gap-2">
                            <button @click="viewOrderDetails(order)" class="text-gray-600 hover:text-primary-green p-1.5 sm:p-2">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            <template x-if="order.status == 'pending'">
                                <button @click="cancelOrder(order.id)" class="text-red-600 hover:bg-red-50 border border-red-300 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition">
                                    Cancel
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Order History Tab -->
    <div x-show="currentTab == 'Order History'" class="space-y-3">
        <template x-if="loadingHistory">
            <div class="flex justify-center p-12 sm:p-16">
                <div class="animate-spin h-10 w-10 sm:h-12 sm:w-12 border-4 border-primary-green border-t-transparent rounded-full"></div>
            </div>
        </template>

        <template x-if="!loadingHistory && historyOrders.length === 0">
            <div class="flex flex-col items-center justify-center bg-white rounded-xl shadow-lg p-12 sm:p-16 text-gray-400">
                <svg class="w-16 h-16 sm:w-20 sm:h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-base sm:text-lg font-medium">No Order History</p>
                <p class="text-xs sm:text-sm mt-1">Completed orders will appear here</p>
            </div>
        </template>

        <template x-for="order in historyOrders" :key="order.id">
            <div class="bg-gray-50 p-4 sm:p-5 rounded-xl border border-gray-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div class="w-full sm:w-auto">
                        <div class="text-sm sm:text-base font-semibold text-gray-700">Order #<span x-text="order.order_number"></span></div>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <span class="px-2 py-1 bg-gray-200 text-gray-700 text-xs font-medium rounded-full capitalize" x-text="order.status"></span>
                            <span class="text-xs text-gray-500" x-text="new Date(order.created_at).toLocaleDateString('en-GB')"></span>
                        </div>
                    </div>
                    <span class="text-base sm:text-lg font-bold text-gray-800">৳<span x-text="order.total"></span></span>
                </div>
            </div>
        </template>
    </div>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('alpine:init', () => {
    Alpine.data('profilePage', () => ({
      tabs: ['Update Profile', 'Current Orders', 'Order History'],
      currentTab: 'Update Profile',
  
      user: {},
      role: '',
      profile: {},
      form: {
        name: '',
        phone: '',
        division_id: '',
        district_id: '',
        upazila_id: '',
        union_id: '',
        address: '',
        current_password: '',
        new_password: ''
      },
  
      divisions: [],
      districts: [],
      upazilas: [],
      unions: [],
      
      loadingDistricts: false,
      loadingUpazilas: false,
      loadingUnions: false,
      updating: false,
      uploadingPhoto: false,
  
      selectedImage: null,
  
      currentOrders: [],
      loadingOrders: false,
  
      historyOrders: [],
      loadingHistory: false,
  
      async init() {
        await this.fetchProfile();
        await this.fetchDivisions();
      },
  
      async changeTab(tab) {
        this.currentTab = tab;
        if (tab == 'Current Orders') {
          this.fetchCurrentOrders();
        } else if (tab == 'Order History') {
          this.fetchOrderHistory();
        }
      },
  
      async fetchProfile() {
        try {
          const res = await fetch('/user/api/profile');
          const data = await res.json();
          this.user = data.user;
          this.role = data.user.role;
          this.profile = data.profile;
  
          this.form.name = data.user.name || '';
          this.form.phone = data.user.phone || '';
          this.form.division_id = data.profile?.division_id || '';
          this.form.district_id = data.profile?.district_id || '';
          this.form.upazila_id = data.profile?.upazila_id || '';
          this.form.union_id = data.profile?.union_id || '';
          this.form.address = data.profile?.address || '';
          
          if (this.form.division_id) {
            await this.fetchDistricts();
          }
          if (this.form.district_id) {
            await this.fetchUpazilas();
          }
          if (this.form.upazila_id) {
            await this.fetchUnions();
          }
        } catch (error) {
          console.error(error);
          Swal.fire('Error', 'Failed to load profile.', 'error');
        }
      },
  
      async fetchDivisions() {
        try {
          const res = await fetch('/api/divisions');
          this.divisions = await res.json();
        } catch (e) {
          console.error(e);
        }
      },
  
      async fetchDistricts() {
        if (!this.form.division_id) return;
        this.loadingDistricts = true;
        try {
          const res = await fetch(`/api/districts/${this.form.division_id}`);
          this.districts = await res.json();
        } catch (e) {
          console.error(e);
        } finally {
          this.loadingDistricts = false;
        }
      },
  
      async fetchUpazilas() {
        if (!this.form.district_id) return;
        this.loadingUpazilas = true;
        try {
          const res = await fetch(`/api/subdistricts/${this.form.district_id}`);
          this.upazilas = await res.json();
        } catch (e) {
          console.error(e);
        } finally {
          this.loadingUpazilas = false;
        }
      },
  
      async fetchUnions() {
        if (!this.form.upazila_id) return;
        this.loadingUnions = true;
        try {
          const res = await fetch(`/api/unions/${this.form.upazila_id}`);
          this.unions = await res.json();
        } catch (e) {
          console.error(e);
        } finally {
          this.loadingUnions = false;
        }
      },
      
      async onDivisionChange() {
        this.form.district_id = '';
        this.form.upazila_id = '';
        this.form.union_id = '';
        this.districts = [];
        this.upazilas = [];
        this.unions = [];
        await this.fetchDistricts();
      },
      
      async onDistrictChange() {
        this.form.upazila_id = '';
        this.form.union_id = '';
        this.upazilas = [];
        this.unions = [];
        await this.fetchUpazilas();
      },
      
      async onUpazilaChange() {
        this.form.union_id = '';
        this.unions = [];
        await this.fetchUnions();
      },
  
      async handleImageUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (file.size > 2048000) {
          Swal.fire('Error', 'Image size must be less than 2MB', 'error');
          event.target.value = '';
          return;
        }

        // Auto-upload immediately
        this.uploadingPhoto = true;
        try {
          const formData = new FormData();
          formData.append('image', file);

          const res = await fetch('/user/api/profile/update-photo', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
          });

          const data = await res.json();

          if (data.success) {
            this.user.image_url = data.image_url;
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: 'Profile photo updated!',
              showConfirmButton: false,
              timer: 2000,
              timerProgressBar: true
            });
          } else {
            Swal.fire('Error', data.message || 'Failed to update photo', 'error');
          }
        } catch (error) {
          console.error(error);
          Swal.fire('Error', 'Something went wrong', 'error');
        } finally {
          this.uploadingPhoto = false;
          event.target.value = '';
        }
      },
  
      async updateProfile() {
        this.updating = true;
        try {
          const formData = new FormData();
          formData.append('name', this.form.name);
          formData.append('phone', this.form.phone);
          formData.append('division_id', this.form.division_id);
          formData.append('district_id', this.form.district_id);
          formData.append('upazila_id', this.form.upazila_id);
          formData.append('union_id', this.form.union_id);
  
          if (this.role != 'consumer') {
            formData.append('address', this.form.address);
          }
  
          if (this.form.current_password) {
            formData.append('current_password', this.form.current_password);
            formData.append('new_password', this.form.new_password);
          }
  
          const res = await fetch('/user/api/profile/update', {
            method: 'POST',
            headers: {  
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
          });
  
          const data = await res.json();
  
          if (data.success) {
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: data.message,
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true
            });
            this.form.current_password = '';
            this.form.new_password = '';
            await this.fetchProfile();
          } else {
            Swal.fire('Error', data.message || 'Update failed.', 'error');
          }
        } catch (error) {
          console.error(error);
          Swal.fire('Error', 'Something went wrong.', 'error');
        } finally {
          this.updating = false;
        }
      },
  
      async fetchCurrentOrders() {
        this.loadingOrders = true;
        try {
          const res = await fetch('/user/api/profile/current-orders');
          const data = await res.json();
          this.currentOrders = data.orders;
        } catch (e) {
          console.error(e);
        } finally {
          this.loadingOrders = false;
        }
      },
  
      async fetchOrderHistory() {
        this.loadingHistory = true;
        try {
          const res = await fetch('/user/api/profile/history');
          const data = await res.json();
          this.historyOrders = data.orders;
        } catch (e) {
          console.error(e);
        } finally {
          this.loadingHistory = false;
        }
      },
  
      async cancelOrder(orderId) {
        const confirm = await Swal.fire({
          title: 'Cancel Order?',
          text: 'This action cannot be undone',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6B7280',
          confirmButtonText: 'Yes, Cancel Order',
          cancelButtonText: 'Keep Order'
        });
  
        if (confirm.isConfirmed) {
          try {
            const res = await fetch(`/user/api/profile/${orderId}/cancel`, {
              method: 'POST',
              headers: {  
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
            });
            const data = await res.json();
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: data.message,
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true
            });
            this.fetchCurrentOrders();
          } catch (e) {
            console.error(e);
            Swal.fire('Error', 'Failed to cancel order.', 'error');
          }
        }
      },
  
      async viewOrderDetails(order) {
        const productsList = order.products.map(item => 
            `<div class="py-2 border-b last:border-0">
                <a href="/product/${item.product.slug}" target="_blank" 
                   class="text-blue-600 hover:underline text-sm font-medium">
                    ${item.product.slug}
                </a> 
                <span class="text-gray-600 text-sm">× ${item.qty}</span>
            </div>`
        ).join('');
        
        Swal.fire({
            title: `Order #${order.order_number}`,
            html: `
                <div class="text-left space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-semibold text-gray-700">Status</span>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full capitalize">${order.status}</span>
                    </div>
                    
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-semibold text-gray-700">Total Amount</span>
                        <span class="text-lg font-bold text-primary-green">৳${order.total}</span>
                    </div>
                    
                    <div class="border rounded-lg p-3">
                        <h4 class="font-semibold text-gray-700 mb-2">Products</h4>
                        <div class="max-h-[200px] overflow-y-auto">
                            ${productsList}
                        </div>
                    </div>
                    
                    <div class="border rounded-lg p-3">
                        <h4 class="font-semibold text-gray-700 mb-2">Delivery Address</h4>
                        <p class="text-sm text-gray-600">${order.address}</p>
                    </div>
                </div>
            `,
            showCloseButton: true,
            confirmButtonText: 'Close',
            width: '600px',
            confirmButtonColor: '#3B5A40'
        });
      },
  
    }));
  });
</script>
@endpush
