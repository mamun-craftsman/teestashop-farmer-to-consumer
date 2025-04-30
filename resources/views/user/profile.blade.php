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
	</style>
@endpush
@section('content')
<div x-data="profilePage" x-init="init()" class="max-w-4xl mx-auto p-1 sm:p-2 md:p-3 lg:p-4 space-y-6">

    <!-- Pills Navigation -->
    <div class="flex space-x-1 md:space-x-2 overflow-x-auto">
        <template x-for="tab in tabs" :key="tab">
            <button @click="changeTab(tab)"
                :class="{'bg-primary-green text-white': currentTab == tab, 'bg-gray-100 text-gray-600': currentTab != tab}"
                class="px-3 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition">
                <span x-text="tab"></span>
            </button>
        </template>
		<form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
			@csrf
			<button type="submit"
				class="px-3 py-2 rounded-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold whitespace-nowrap transition">
				Logout
			</button>
		</form>
    </div>

    <!-- Update Profile -->
    <div x-show="currentTab == 'Update Profile'" class="bg-white p-1 sm:p-2 md:p-4 lg:p-5  shadow space-y-1 sm:space-y-2 md:space-y-4 lg:space-y-6">
        
        <div class="flex flex-col items-center gap-1 sm:gap-2 lg:gap-3">
            <img :src="user.image_url" class="h-20 w-20 rounded-full object-cover border-2 border-primary-green" alt="User Image">
            <div class="text-center">
                <div class="font-semibold text-gray-700" x-text="user.name"></div>
                <div class="text-sm text-gray-500" x-text="user.phone ? user.phone : (user.email ?? 'No Contact Info')"></div>
            </div>
        </div>

        <form @submit.prevent="updateProfile" class="space-y-2 md:space-y-4">
			<label for="image" class="text-sm font-bold">Change Photo: </label>
            <input id = "image" type="file" @change="handleImageUpload($event)" class="text-sm file:bg-green-500">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" x-model="form.name" placeholder="Name" class="input">
                <input type="text" x-model="form.phone" placeholder="Phone" class="input">
                <input type="password" x-model="form.current_password" placeholder="Current Password" class="input">
                <input type="password" x-model="form.new_password" placeholder="New Password (Optional)" class="input">
            </div>

            <!-- Location fields -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <select x-model="form.division_id" @change="fetchDistricts" class="input">
                    <option value="">Select Division</option>
                    <template x-for="division in divisions" :key="division.id">
                        <option :value="division.id" x-text="division.name"></option>
                    </template>
                </select>

                <select x-model="form.district_id" @change="fetchUpazilas" class="input">
                    <option value="">Select District</option>
                    <template x-for="district in districts" :key="district.id">
                        <option :value="district.id" x-text="district.name"></option>
                    </template>
                </select>

                <select x-model="form.upazila_id" @change="fetchUnions" class="input">
                    <option value="">Select Upazila</option>
                    <template x-for="upazila in upazilas" :key="upazila.id">
                        <option :value="upazila.id" x-text="upazila.name"></option>
                    </template>
                </select>

                <select x-model="form.union_id" class="input">
                    <option value="">Select Union</option>
                    <template x-for="union in unions" :key="union.id">
                        <option :value="union.id" x-text="union.name"></option>
                    </template>
                </select>


                <template x-if="role != 'consumer'">
                    <input type="text" x-model="form.address" placeholder="Business Address" class="input col-span-2">
                </template>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-primary-green hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow">
                    Update Profile
                </button>
            </div>
        </form>

    </div>

    <!-- Current Orders -->
    <div x-show="currentTab == 'Current Orders'" class="space-y-1 md:space-y-4">

        <template x-if="loadingOrders">
            <div class="flex justify-center p-10">
                <div class="animate-spin h-10 w-10 border-4 border-primary-green border-t-transparent rounded-full"></div>
            </div>
        </template>

        <template x-if="!loadingOrders && currentOrders.length === 0">
            <div class="flex flex-col items-center text-gray-400 mt-6">
                <i class="fas fa-box-open text-5xl"></i>
                <p class="text-sm mt-2">No Current Orders</p>
            </div>
        </template>

        <template x-for="order in currentOrders" :key="order.id">
            <div class="bg-white p-1 sm:p-2 lg:p-3 rounded-lg shadow flex justify-between items-center">
                <div>
                    <div class="font-semibold text-gray-700">Order #<span x-text="order.order_number"></span></div>
                    <div class="text-xs text-gray-500" x-text="order.status"></div>
                </div>
                <div class="flex items-center gap-1 sm:gap-2 lg:gap-3">
                    <span class="text-sm font-bold text-primary-green" x-text="`৳${order.total}`"></span>
                    <button @click="viewOrderDetails(order)" class="text-gray-600 hover:text-primary-green">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <template x-if="order.status == 'pending'">
                        <button @click="cancelOrder(order.id)" class="text-red-600 hover:text-red-800 text-xs font-bold border border-red-300 px-2 py-1 rounded-full">
                            Cancel
                        </button>
                    </template>
                </div>
            </div>
        </template>

    </div>

    <!-- Order History -->
    <div x-show="currentTab == 'Order History'" class="space-y-1 md:space-y-4">

        <template x-if="loadingHistory">
            <div class="flex justify-center p-10">
                <div class="animate-spin h-10 w-10 border-4 border-primary-green border-t-transparent rounded-full"></div>
            </div>
        </template>

        <template x-if="!loadingHistory && historyOrders.length === 0">
            <div class="flex flex-col items-center text-gray-400 mt-6">
                <i class="fas fa-history text-5xl"></i>
                <p class="text-sm mt-2">No Order History</p>
            </div>
        </template>

        <template x-for="order in historyOrders" :key="order.id">
            <div class="bg-gray-100 p-1 sm:p-2 md:p-3 lg:p-4 rounded-lg flex justify-between items-center">
                <div>
                    <div class="font-semibold text-gray-700">Order #<span x-text="order.order_number"></span></div>
                    <div class="text-xs text-gray-500" x-text="order.status"></div>
                </div>
                <span class="text-sm font-bold text-gray-700" x-text="`৳${order.total}`"></span>
            </div>
        </template>

    </div>

</div>
@endsection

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
	
			selectedImage: null,
	
			currentOrders: [],
			loadingOrders: false,
	
			historyOrders: [],
			loadingHistory: false,
	
			init() {
				this.fetchProfile();
				this.fetchDivisions();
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
					this.form.village = data.profile?.village || '';
					this.form.address = data.profile?.address || '';
				} catch (error) {
					console.error(error);
					Swal.fire('Error', 'Failed to load profile.', 'error');
				}
			},
	
			async fetchDivisions() {
				try {
					const res = await fetch('/api/divisions');
					const data = await res.json();
					this.divisions = data;
					if (this.form.division_id) {
						this.fetchDistricts();
					}
				} catch (e) {
					console.error(e);
				}
			},
	
			async fetchDistricts() {
				try {
					const res = await fetch(`/api/districts/${this.form.division_id}`);
					const data = await res.json();
					this.districts = data;
					if (this.form.district_id) {
						this.fetchUpazilas();
					}
				} catch (e) {
					console.error(e);
				}
			},
	
			async fetchUpazilas() {
				try {
					const res = await fetch(`/api/subdistricts/${this.form.district_id}`);
					const data = await res.json();
					this.upazilas = data;
					if (this.form.upazila_id) {
						this.fetchUnions();
					}
				} catch (e) {
					console.error(e);
				}
			},
	
			async fetchUnions() {
				try {
					const res = await fetch(`/api/unions/${this.form.upazila_id}`);
					const data = await res.json();
					this.unions = data;
				} catch (e) {
					console.error(e);
				}
			},
	
			handleImageUpload(event) {
				const file = event.target.files[0];
				if (file) {
					this.selectedImage = file;
					this.user.image_url = URL.createObjectURL(file);
				}
			},
	
			async updateProfile() {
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
	
					if (this.selectedImage) {
						formData.append('image', this.selectedImage);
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
						Swal.fire('Success', data.message, 'success');
						this.fetchProfile();
					} else {
						Swal.fire('Error', data.message || 'Update failed.', 'error');
					}
				} catch (error) {
					console.error(error);
					Swal.fire('Error', 'Something went wrong.', 'error');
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
					title: 'Are you sure?',
					text: 'Do you want to cancel this order?',
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#d33',
					cancelButtonColor: '#3085d6',
					confirmButtonText: 'Yes, Cancel it!'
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
						Swal.fire('Cancelled!', data.message, 'success');
						this.fetchCurrentOrders();
					} catch (e) {
						console.error(e);
						Swal.fire('Error', 'Failed to cancel order.', 'error');
					}
				}
			},
	
			async viewOrderDetails(order) {
    const productsList = order.products.map(item => 
        `<div class="py-1">
            <a href="/product/${item.product.slug}" target="_blank" 
               class="text-blue-600 hover:underline text-xs turncate">
                ${item.product.slug}
            </a> 
            <span class="text-gray-600">× ${item.qty}</span>
        </div>`
    ).join('');
    
    Swal.fire({
        title: `#${order.order_number}`,
        html: `
            <div class="text-left space-y-2">
                <p><strong class="text-gray-700">Status:</strong> 
                   <span class="capitalize">${order.status}</span></p>
                <p><strong class="text-gray-700">Total:</strong> 
                   ৳${order.total}</p>
                
                <div class="border-t pt-2">
                    <strong class="text-gray-700">Products:</strong>
                    <div class="max-h-[200px] overflow-y-auto mt-2 text-sm">
                        ${productsList}
                    </div>
                </div>
                
                <div class="border-t pt-2">
                    <strong class="text-gray-700">Delivery Address:</strong>
                    <p class="mt-1 text-sm">${order.address}</p>
                </div>
            </div>
        `,
        showCloseButton: false,
        confirmButtonText: 'Close',
        width: '650px',
        customClass: {
            popup: 'text-left',
            htmlContainer: 'overflow-visible'
        }
    });
},
	
		}));
	});
	</script>
	


