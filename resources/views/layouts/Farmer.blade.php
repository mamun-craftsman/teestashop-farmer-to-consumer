<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard</title>

    <!-- Common -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
	<!--Tom select-->
	<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
	<style>
        /* Match your existing input styles */
        .ts-control {
            background-color: #e5dbb6 !important; /* your beige color */
            color: #333;

        }
        
        /* On focus */
        .ts-control.focus {
            border-color: #86efac !important; /* your primary-green */
            box-shadow: 0 0 0 1px #86efac !important;
        }
        
        /* Dropdown menu */
        .ts-dropdown {
            overflow-y: auto;
            z-index: 9999;
        }
        
        /* Option highlight */
        .ts-dropdown .active {
            background-color: #d9f99d !important; /* light green highlight */
            color: #000;
        }
        </style>

    @stack('styles')
</head>

<body class="bg-main-background text-dark-gray poppins-regular" x-data="{ open: false }"
      :class="{ 'overflow-hidden fixed h-screen w-full': open }">

    <div class="section-header flex items-center justify-between rounded-xl shadow-md m-1 px-3">
        <a href="/"><img src="{{ asset('/icons/teesta.svg') }}" alt="Logo" class="h-12 w-16"></a>
        <h1 class=" text-sm md:text-lg font-semibold py-3">👨‍🌾 Farmer Dashboard</h1>
        <div class="flex items-center space-x-3 py-3">
            <button>🔔</button>
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open">👤</button>
                <div x-show="open" @click.away="open = false"
                     class="absolute right-0 mt-2 w-32 bg-white text-dark-brown border shadow text-sm z-50">
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block px-4 py-2 text-left w-full hover:bg-gray-100">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @yield('content')

    <!-- Bottom Navigation -->
    <div x-data="farmerNav()" x-init="init()" class="fixed bottom-0 left-0 right-0 z-50 bg-white text-dark-brown border-t border-light-gray shadow-inner">
        <div class="flex justify-evenly items-center px-2 py-2 text-xs md:text-sm gap-2">
            <template x-for="item in visibleItems" :key="item.label">
                <a :href="item.link" class="flex flex-col items-center justify-center hover:text-primary-green">
                    <i :class="item.icon" class="text-lg mb-1"></i>
                    <span x-text="item.label"></span>
                </a>
            </template>
            <div class="relative" x-data="{ open: false }" x-show="moreItems.length > 0">
                <button @click="open = !open" class="flex flex-col items-center justify-center hover:text-primary-green">
                    <i class="fas fa-ellipsis-h text-lg mb-1"></i>
                    <span>More</span>
                </button>
                <div x-show="open" @click.away="open = false"
                     class="absolute bottom-full mb-2 w-40 right-0 bg-white border border-light-gray rounded shadow-md z-50">
                    <template x-for="item in moreItems" :key="item.label">
                        <a :href="item.link" class="flex items-center px-3 py-2 hover:bg-secondary-beige border-b border-light-gray">
                            <i :class="item.icon" class="mr-2 w-5"></i>
                            <span x-text="item.label" class="truncate"></span>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </div>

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
        function farmerNav() {
            const items = [
                { label: "Home", icon: "fas fa-home", link: "#" },
                { label: "Sell", icon: "fas fa-money-bill-trend-up", link: "{{route('farmer.product.create')}}" },
                { label: "My Products", icon: "fas fa-leaf", link: "{{route('farmer.product.show')}}" },
                { label: "Orders", icon: "fas fa-box", link: "#" },
                { label: "Payment History", icon: "fas fa-file-invoice-dollar", link: "{{route('farmer.history')}}" },
                { label: "Contact", icon: "fas fa-phone", link: "#" },
            ];

            const getLimit = () => {
                if (window.innerWidth >= 1280) return 5;
                if (window.innerWidth >= 768) return 4;
                if (window.innerWidth >= 640) return 3;
                return 3;
            };

            return {
                items,
                visibleItems: [],
                moreItems: [],
                init() {
                    this.splitItems();
                    window.addEventListener('resize', () => this.splitItems());
                },
                splitItems() {
                    const limit = getLimit();
                    this.visibleItems = this.items.slice(0, limit);
                    this.moreItems = this.items.slice(limit);
                }
            };
        }
    </script>

    @stack('scripts')
</body>
</html>
