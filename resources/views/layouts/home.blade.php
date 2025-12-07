<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Home - E-Commerce Platform</title>

    <!-- Common -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-clifford: #da373d;
        }

        html,
        body {
            overscroll-behavior: none;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">

    <!-- sweet alert2 for notifiucation-->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">






    <!-- Alpine.js CDN (For interactive UI elements) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <!-- Tom Select CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <style>
        /* Match your existing input styles */
        .ts-control {
            background-color: #e5dbb6 !important;
            /* your beige color */
            color: #333;

        }

        /* On focus */
        .ts-control.focus {
            border-color: #86efac !important;
            /* your primary-green */
            box-shadow: 0 0 0 1px #86efac !important;
        }

        /* Dropdown menu */
        .ts-dropdown {
            overflow-y: auto;
            z-index: 9999;
        }

        /* Option highlight */
        .ts-dropdown .active {
            background-color: #d9f99d !important;
            /* light green highlight */
            color: #000;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-main-background text-dark-gray poppins-regular" x-data="{ open: false }"
    :class="{ 'overflow-hidden fixed h-screen w-full': open }">

    <!-- Header -->
    <header class="bg-primary-green text-white px-4 py-2" x-data="{ open: false }" x-cloak>
        <div class="max-w-7xl mx-auto flex justify-between md:justify-around items-center">

            <!-- Logo -->
            <a href="/" class="flex items-center space-x-2">
                <img src="{{ asset('icons/teesta.svg') }}" alt="Teesta Logo" class="h-10 w-auto">
            </a>

            <div class="relative w-full max-w-[300px]  mx-auto hidden md:inline-block">
                <form action="/shop" method="get"
                    class="relative bg-gradient-to-br from-green-500 to-green-600 p-[2px] rounded-full shadow-inner shadow-green-800">
                    <div class="bg-white rounded-full flex items-center pl-4 pr-2 py-1">
                        <input name="search" id="search" type="text" placeholder="Search for tags…"
                            class="flex-1 text-dark-brown bg-transparent placeholder-gray-400 text-sm md:text-base outline-none py-1"
                            style="background: white; border:none" />
                        <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-full transition focus:outline-none focus:ring-2 focus:ring-green-400 shadow-md"
                            title="Search">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>



            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center space-x-6">
                <a href="/" class="flex items-center space-x-1 hover:text-gray-200">
                    <i class="fas fa-home"></i><span>Home</span>
                </a>
                <a href="{{ route('shop.view') }}" class="flex items-center space-x-1 hover:text-gray-200">
                    <i class="fas fa-store"></i><span>Shop</span>
                </a>
                <a href="{{ route('store.view') }}" class="flex items-center space-x-1 hover:text-gray-200">
                    <i class="fa-solid fa-shop"></i><span>Find Store</span>
                </a>
                <a href="#" class="flex items-center space-x-1 hover:text-gray-200">
                    <i class="fas fa-cogs"></i><span>How we Work</span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="flex items-center space-x-1 hover:text-gray-200">
                        <i class="fas fa-sign-in-alt"></i><span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center space-x-1 hover:text-gray-200">
                        <i class="fas fa-user-plus"></i><span>Register</span>
                    </a>
                @else
                    @php
                        $user = Auth::user();
                        $dashboardRoute = match ($user->role) {
                            'admin' => route('admin.dashboard'),
                            'farmer' => route('farmer.dashboard'),
                            'agent' => route('agent.dashboard'),
                            'store_manager' => route('storemanager.dashboard'),
                            'consumer', 'small_business', 'medium_business' => route('userDashboard', [
                                'userName' => $user->username,
                            ]),
                            default => route('home'),
                        };
                    @endphp

                    <a href="{{ $dashboardRoute }}" class="flex items-center space-x-1 hover:text-gray-200">
                        <i class="fas fa-user-circle"></i><span>Profile</span>
                    </a>
                @endguest

                <button @click="$store.miniCart.toggleCart()" class="relative">
                    <i class="fas fa-shopping-cart "></i>
                    <span x-show="$store.miniCart.cart.length > 0"
                        class="absolute -top-2 -right-2 bg-red-600 text-xs text-white rounded-full px-1.5">
                        <span x-text="$store.miniCart.cart.length"></span>
                    </span>
                </button>


            </nav>

            <!-- Mobile Right Side Icons -->
            <div class="flex items-center space-x-4 lg:hidden">
                <a href="javascript:void(0)" @click="$store.miniCart.toggleCart()" class="text-white relative">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span x-show="$store.miniCart.cart.length > 0"
                        class="absolute -top-1 -right-2 bg-red-500 text-xs w-4 h-4 rounded-full flex items-center justify-center"
                        x-text="$store.miniCart.cart.length"></span>
                </a>
                @auth
                    @php
                        $user = Auth::user();
                        $dashboardRoute = match ($user->role) {
                            'admin' => null, // Skip rendering
                            'farmer' => route('farmer.dashboard'),
                            'agent' => route('agent.dashboard'),
                            'store_manager' => route('storemanager.dashboard'),
                            'consumer', 'small_business', 'medium_business' => route('userDashboard', [
                                'userName' => $user->username,
                            ]),
                            default => route('home'),
                        };
                    @endphp

                    @if ($dashboardRoute)
                        <a href="{{ $dashboardRoute }}" class="text-white">
                            <i class="fas fa-user-circle text-2xl"></i>
                        </a>
                    @endif

                @endauth
                <!-- Mobile Menu Button -->
                <button @click="open = !open" class="text-white focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

        </div>

        <!-- Mobile Sidebar -->
        <div x-show="open" class="fixed inset-0 bg-black bg-opacity-50 z-40 flex justify-end"
            @click.away="open = false" x-transition>
            <div class="bg-primary-green w-3/4 max-w-xs h-full p-6 space-y-6">

                <div class="flex justify-end">
                    <button @click="open = false"
                        class="text-white text-2xl border-2 border-white rounded-full px-[11px] py-1">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <nav class="flex flex-col space-y-4 text-lg">
                    <a href="/" class="flex items-center space-x-2 hover:text-gray-200">
                        <i class="fas fa-home"></i><span>Home</span>
                    </a>
                    <a href="{{ route('shop.view') }}" class="flex items-center space-x-2 hover:text-gray-200">
                        <i class="fas fa-store"></i><span>Shop</span>
                    </a>
                    <a href="{{ route('store.view') }}" class="flex items-center space-x-2 hover:text-gray-200">
                        <i class="fa-solid fa-shop"></i><span>Find Store</span>
                    </a>
                    <a href="#" class="flex items-center space-x-2 hover:text-gray-200">
                        <i class="fas fa-cogs"></i><span>How we Work</span>
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="flex items-center space-x-2 hover:text-gray-200">
                            <i class="fas fa-sign-in-alt"></i><span>Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center space-x-2 hover:text-gray-200">
                            <i class="fas fa-user-plus"></i><span>Register</span>
                        </a>
                    @else
                        @php
                            $user = Auth::user();
                            $profileRoute = match ($user->role) {
                                'farmer' => route('farmer.dashboard'),
                                'agent' => route('agent.dashboard'),
                                'store_manager' => route('storemanager.dashboard'),
                                'consumer', 'small_business', 'medium_business' => route('userDashboard', [
                                    'userName' => $user->username,
                                ]),
                                default => null,
                            };
                        @endphp

                        @if ($profileRoute)
                            <a href="{{ $profileRoute }}" class="flex items-center space-x-2 hover:text-gray-200">
                                <i class="fas fa-user-circle"></i><span>Profile</span>
                            </a>
                        @endif

                    @endguest



                </nav>

            </div>
        </div>
    </header>

    <!-- MiniCart Dropdown -->
    <div x-show="$store.miniCart.open" @click.outside="$store.miniCart.closeCart()" x-transition
        class="fixed top-17 right-0 w-80 sm:w-96 bg-white shadow-lg overflow-hidden text-gray-700 z-50" x-cloak>

        <!-- Header with Cross Icon -->
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-lg font-bold">Your Cart</h2>
            <button @click="$store.miniCart.closeCart()" class="text-gray-500 hover:text-gray-800">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="p-4 max-h-[70vh] overflow-y-auto">

            <template x-if="$store.miniCart.cart.length === 0">
                <p class="text-center text-gray-400">Your cart is empty.</p>
            </template>

            <template x-for="item in $store.miniCart.cart" :key="item.product.id">
                <div class="flex items-center mb-4 border-b pb-2">
                    <img :src="item.product.thumbnail_image ?
                        (item.product.thumbnail_image.startsWith('http') ?
                            item.product.thumbnail_image :
                            '/storage/' + item.product.thumbnail_image) :
                        '/icons/placeholder.png'"
                        class="h-12 w-12 rounded object-cover" alt="Product Image">

                    <div class="ml-3 flex-1 overflow-hidden">
                        <div class="font-semibold text-sm truncate" x-text="item.product.title"></div>
                        <div class="text-xs text-gray-500"
                            x-text="`৳${item.product.price} / ${item.product.unit_name || 'unit'}`"></div>

                        <div class="flex items-center mt-1 gap-2">
                            <button @click="$store.miniCart.decreaseQty(item.product.id)"
                                class="text-gray-600 hover:text-primary-green">-</button>
                            <span class="text-sm" x-text="item.qty"></span>
                            <button @click="$store.miniCart.increaseQty(item.product.id)"
                                class="text-gray-600 hover:text-primary-green">+</button>
                        </div>
                    </div>
                    <button @click="$store.miniCart.removeItem(item.product.id)"
                        class="text-red-500 ml-2 hover:text-red-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </template>

            <div class="mt-4 border-t pt-4">
                <div class="flex justify-between text-sm font-semibold">
                    <span>Subtotal</span>
                    <span x-text="`৳${$store.miniCart.subtotal().toFixed(2)}`"></span>
                </div>

                <button @click="$store.miniCart.goToCheckout()"
                    class="w-full bg-primary-green hover:bg-green-700 text-white font-bold py-2 mt-4 rounded transition">
                    Confirm Order
                </button>
            </div>
        </div>
    </div>

    <div class="relative w-full mx-auto md:hidden">
        <form action="/shop" method="get" class="relative">
            <input name="search" id="search" type="text" placeholder="Search for products"
                class="w-full pl-4 pr-12 py-2 md:rounded-full border-2 border-gray-300 focus:border-green-500 focus:shadow-[0_0_8px_rgba(16,185,129,0.5)] transition-shadow outline-none" />

            <button type="submit"
                class="absolute top-1/2 right-3 transform -translate-y-1/2 bg-green-500 hover:bg-green-600 text-white p-2 rounded-full focus:outline-none focus:ring-2 focus:ring-green-400 animate-pulse"
                title="Search">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </button>
        </form>
    </div>








    @yield('content')








    <!-- FOOTER: Vibrant & Premium -->
    <footer class="bg-[#654321] text-white pt-14 pb-8 px-4 sm:px-6 lg:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">

            <!-- Facebook Live Highlight -->
            <div>
                <h3 class="text-xl font-bold text-green-400 mb-3">🌾 Live From the Fields</h3>
                <p class="text-sm text-white/80 mb-4 leading-relaxed">
                    We go live every week from farms and villages to show you how products are grown, collected, and
                    sold — transparently.
                </p>
                <a href="https://facebook.com" target="_blank"
                    class="inline-block bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-full font-semibold text-sm transition-all">
                    Watch on Facebook Live
                </a>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold text-green-200 mb-2">Quick Links</h3>
                <ul class="space-y-1 text-sm text-white/80">
                    <li><a href="/about" class="hover:text-green-400 transition">About Us</a></li>
                    <li><a href="/terms" class="hover:text-green-400 transition">Terms & Conditions</a></li>
                    <li><a href="/privacy" class="hover:text-green-400 transition">Privacy Policy</a></li>
                    <li><a href="/sitemap" class="hover:text-green-400 transition">Sitemap</a></li>
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h3 class="text-lg font-semibold text-green-200 mb-2">Follow Us</h3>
                <div class="flex space-x-4 mt-3">
                    <a href="https://facebook.com" target="_blank" class="hover:scale-110 transition">
                        <img src="{{ asset('icons/facebook-icon.svg') }}" alt="Facebook" class="h-6 w-6">
                    </a>
                    <a href="https://youtube.com" target="_blank" class="hover:scale-110 transition">
                        <img src="{{ asset('icons/youtube-icon.svg') }}" alt="YouTube" class="h-6 w-6">
                    </a>
                    <a href="https://instagram.com" target="_blank" class="hover:scale-110 transition">
                        <img src="{{ asset('icons/instagram-icon.svg') }}" alt="Instagram" class="h-6 w-6">
                    </a>
                </div>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-lg font-semibold text-green-200 mb-2">Contact</h3>
                <p class="text-sm text-white/80">📍 Teesta Shop HQ, Dhaka</p>
                <p class="text-sm text-white/80 mt-1">📞 +880 1XXXXXXXXX</p>
                <p class="text-sm text-white/80 mt-1">✉️ hello@teestashop.com</p>
            </div>
        </div>

        <!-- Bottom Strip -->
        <div class="mt-10 border-t border-white/10 pt-6 text-center text-sm text-white/60">
            &copy; 2025 Teesta Shop. All rights reserved. Built for Bangladesh.
        </div>
    </footer>


    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @elseif (session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: @json(session('error')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @elseif (session('warning'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: @json(session('warning')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @elseif (session('info'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: @json(session('info')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
    </script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('miniCart', {
                cart: JSON.parse(sessionStorage.getItem('miniCart')) || [],
                open: false,

                toggleCart() {
                    this.open = !this.open;
                },

                openCart() {
                    this.open = true;
                },

                closeCart() {
                    this.open = false;
                },

                addItem(product) {
                    const found = this.cart.find(item => item.product.id === product.id);
                    if (found) {
                        found.qty++;
                    } else {
                        this.cart.push({
                            product,
                            qty: 1
                        });
                    }
                    this.saveCart();
                    this.openCart();
                },

                removeItem(productId) {
                    this.cart = this.cart.filter(item => item.product.id !== productId);
                    this.saveCart();
                },

                increaseQty(productId) {
                    const item = this.cart.find(item => item.product.id === productId);
                    if (item) {
                        item.qty++;
                        this.saveCart();
                    }
                },

                decreaseQty(productId) {
                    const item = this.cart.find(item => item.product.id === productId);
                    if (item && item.qty > 1) {
                        item.qty--;
                        this.saveCart();
                    }
                },

                subtotal() {
                    return this.cart.reduce((total, item) => total + (item.product.price * item.qty), 0);
                },

                saveCart() {
                    sessionStorage.setItem('miniCart', JSON.stringify(this.cart));
                },

                goToCheckout() {
                    window.location.href = '/checkout'; // you can later change this
                },

            });
        });
    </script>




    @stack('scripts')


</body>

</html>
