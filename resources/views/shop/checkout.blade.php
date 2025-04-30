@extends('layouts.home')

@section('content')
    <div x-data="checkoutPage" x-init="init()"
        class="max-w-4xl mx-auto p-1 sm:p-2 md:p-3 lg:p-4 space-y-1 sm:space-y-2 md:space-y-3 lg:space-y-4">

        <!-- Cart Items Review -->
        <div class="bg-white p-4 rounded-lg shadow  space-y-1 sm:space-y-2 lg:space-y-3">
            <h2 class="text-lg font-bold mb-4 text-gray-700">🛒 Your Cart</h2>

            <template x-if="$store.miniCart.cart.length === 0">
                <div class="text-gray-400 text-center py-10">
                    <i class="fas fa-shopping-cart text-5xl mb-3"></i>
                    <p>Your cart is empty.</p>
                </div>
            </template>

            <template x-for="item in $store.miniCart.cart" :key="item.product.id">
                <div class="flex items-center justify-between border-b pb-2">
                    <div class="flex items-center gap-3">
                        <img :src="item.product.thumbnail_image ?
                            (item.product.thumbnail_image.startsWith('http') ?
                                item.product.thumbnail_image :
                                '/storage/' + item.product.thumbnail_image) :
                            '/icons/placeholder.png'"
                            class="h-12 w-12 rounded object-cover" alt="Product Image">
                        <div>
                            <div class="font-semibold text-sm text-gray-700" x-text="item.product.title"></div>
                            <div class="text-xs text-gray-500"
                                x-text="`৳${item.product.price} / ${item.product.unit_name}`"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="$store.miniCart.decreaseQty(item.product.id)"
                            class="text-gray-600 hover:text-primary-green">-</button>
                        <span class="text-sm" x-text="item.qty"></span>
                        <button @click="$store.miniCart.increaseQty(item.product.id)"
                            class="text-gray-600 hover:text-primary-green">+</button>
                    </div>
                </div>
            </template>

            <div class="flex justify-between items-center font-bold text-gray-700 pt-4">
                <span>Total</span>
                <span x-text="`৳${$store.miniCart.subtotal().toFixed(2)}`"></span>
            </div>
        </div>

        <!-- Delivery Info and Message -->
        <div class="bg-white p-4 rounded-lg shadow space-y-4 relative overflow-hidden">
            <div class="absolute inset-0">
                <svg class="w-full h-full opacity-10" preserveAspectRatio="none" viewBox="0 0 1440 320">
                    <path fill="#10b981" fill-opacity="1"
                        d="M0,64L48,80C96,96,192,128,288,154.7C384,181,480,203,576,192C672,181,768,139,864,122.7C960,107,1056,117,1152,128C1248,139,1344,149,1392,154.7L1440,160V320H1392C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320H0Z">
                    </path>
                </svg>
            </div>

            <div class="relative z-10 space-y-2 text-gray-700">
                <h2 class="font-bold text-lg">🚚 Delivery Options</h2>
                <ul class="text-sm space-y-1">
                    <li>🏬 Pick Up from Store: <b>FREE</b></li>
                    <li>🏠 Home Delivery:
                        <ul class="ml-4 list-disc text-xs">
                            <li>Same Upazila — <b>৳40</b></li>
                            <li>Same District — <b>৳60</b></li>
                            <li>Inside Dhaka — <b>৳80</b></li>
                            <li>Outside Dhaka — <b>৳120</b></li>
                        </ul>
                    </li>
                </ul>
                <p class="text-xs italic text-gray-500 pt-2">🛡️ If not matched, we'll contact you. Best service guaranteed.
                </p>
            </div>
        </div>

        <!-- Shipping Information Form -->
        <div class="bg-white p-4 rounded-lg shadow space-y-4">
            <h2 class="text-lg font-bold text-gray-700 mb-2">Shipping Details</h2>

            <form @submit.prevent="confirmOrder" class="space-y-2 sm:space-y-3 lg:space-y-4">
                <input type="text" x-model="shipping.name" placeholder="Full Name" required
                    class="input w-full px-1 py-2">
                <input type="text" x-model="shipping.phone" placeholder="Phone Number" required
                    class="input w-full px-1 py-2">
                <textarea x-model="shipping.address" placeholder="Full Shipping Address" required
                    class="px-1 py-2 input w-full border border-red-900"></textarea>

                <div class="text-right">
                    <button type="submit" :disabled="processing"
                        class="bg-primary-green hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow"
                        x-text="processing ? 'Processing...' : 'Confirm Order'">
                    </button>

                </div>
            </form>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('miniCart', {
                cart: JSON.parse(sessionStorage.getItem('miniCart')) || [],
                open: false,

                increaseQty(productId) {
                    const item = this.cart.find(i => i.product.id === productId);
                    if (item) {
                        item.qty++;
                        this.save();
                    }
                },

                decreaseQty(productId) {
                    const item = this.cart.find(i => i.product.id === productId);
                    if (item && item.qty > 1) {
                        item.qty--;
                        this.save();
                    }
                },

                subtotal() {
                    return this.cart.reduce((sum, item) => sum + item.product.price * item.qty, 0);
                },

                save() {
                    sessionStorage.setItem('miniCart', JSON.stringify(this.cart));
                },

                toggleCart() {
                    this.open = !this.open;
                },

                openCart() {
                    this.open = true;
                },

                closeCart() {
                    this.open = false;
                },
				saveCart() {
                    sessionStorage.setItem('miniCart', JSON.stringify(this.cart));
                },

                clear() {
                    this.cart = [];
                    this.save();
                },
				removeItem(productId) {
                    this.cart = this.cart.filter(item => item.product.id !== productId);
                    this.saveCart();
                }
            });

            Alpine.data('checkoutPage', () => ({
                    shipping: {
                        name: '',
                        phone: '',
                        address: ''
                    },
                    processing: false,

                    init() {
                        this.prefill();
                    },

                    prefill() {
                        @auth
                        this.shipping.name = '{{ auth()->user()->name }}';
                        this.shipping.phone = '{{ auth()->user()->phone ?? '' }}';
                        this.shipping.address =
                            '{{ auth()->user()->consumer->village ?? (auth()->user()->smallBusiness->address ?? (auth()->user()->mediumBusiness->address ?? '')) }}';
                    @endauth
                },

                async confirmOrder() {
                    if (Alpine.store('miniCart').cart.length === 0) {
                        Swal.fire('Oops!', 'Your cart is empty.', 'warning');
                        return;
                    }

                    this.processing = true;

                    try {
                        const res = await fetch('/checkout/confirm', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                name: this.shipping.name,
                                phone: this.shipping.phone,
                                address: this.shipping.address,
                                cart: Alpine.store('miniCart').cart,
                                subtotal: Alpine.store('miniCart').subtotal()
                            })
                        });

                        const data = await res.json();

                        if (data.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Your order has been placed successfully!',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });

                            Alpine.store('miniCart').clear();

                            setTimeout(() => {
                                window.location.href = '/';
                            }, 3000); // wait 3 seconds before redirect
                        } else {
                            Swal.fire('Error', data.message || 'Something went wrong.', 'error');
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire('Error', 'Network error.', 'error');
                    } finally {
                        this.processing = false;
                    }
                }
            }));
        });
    </script>
@endpush
