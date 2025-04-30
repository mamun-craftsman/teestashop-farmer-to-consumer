@extends('layouts.home')
@section('content')
    <!-- Instruction Modal -->
	<div x-data="{ open: true }"
	x-show="open"
	x-init="document.body.classList.add('overflow-hidden')"
	x-effect="if (!open) document.body.classList.remove('overflow-hidden')"
	style="backdrop-filter: blur(3px)"
	class="fixed inset-0 z-50 flex items-center justify-center bg-gray-700 bg-opacity-50">

   <div class="relative w-full mx-1 max-w-lg bg-white shadow-lg p-1 sm:p-3 md:p-6 overflow-y-auto max-h-[90vh]">

	   <!-- Close Button -->
	   <button @click="open = false"
			   class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl font-bold leading-none focus:outline-none transition transform hover:scale-110"
			   aria-label="Close">&times;</button>

	   <!-- Heading -->
	   <h2 class="text-2xl sm:text-3xl font-extrabold text-dark-brown mb-4 text-center">📘 Instructions</h2>

	   <!-- Content -->
	   <div class="text-left text-sm sm:text-base text-gray-700 space-y-3">
		   <span class="text-xs italic">Instruction will be always on the homepage</span>
		   <p>For now, we’re simplifying registration. No password input is needed during sign-up. Instead, we use predefined passwords for each user type:</p>

		   <ul class="space-y-1 list-disc list-inside">
			   <li><strong>👨‍🌾 Farmer:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">farmer123</code></li>
			   <li><strong>🚴 Agent:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">agent123</code></li>
			   <li><strong>🏪 Store Manager:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">storemanager123</code></li>
			   <li><strong>🏬 Small Business:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">smallbiz123</code></li>
			   <li><strong>🏢 Medium Business:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">medium123</code></li>
			   <li><strong>👤 Consumer:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">consumer123</code></li>
		   </ul>

		   <hr class="my-2 border-t border-gray-300">

		   <p class="font-semibold text-green-700">🔐 Admin Credentials:</p>
		   <ul class="list-disc list-inside">
			   <li><strong>Email:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">admin@email.com</code></li>
			   <li><strong>Password:</strong> <code class="bg-gray-100 px-1 py-0.5 rounded">12345678</code></li>
		   </ul>

		   <p class="mt-2 text-gray-500 italic text-sm">
			   We’ll implement secure registration and complete OTP based authentication system later after testing phase. Feedback? 
			   <a href="mailto:200101.cse@student.just.edu.bd"
				  class="px-1 rounded text-xs italic bg-gray-200 text-dark-brown hover:text-green-600 transition">
				   200101.cse@student.just.edu.bd
			   </a>
		   </p>
	   </div>
   </div>
</div>



    <!-- Section 1: The Broken Chain -->
    <section class="relative overflow-hidden bg-white text-center py-24 sm:py-32 px-4 sm:px-6 lg:px-8">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/broken-field.jpg') }}" alt="Broken Chain"
                class="w-full h-full object-cover" style="object-position: center 10%;">
            <div
                class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/20 to-transparent z-10 mix-blend-multiply">
            </div>
        </div>

        <!-- Content -->
        <div class="relative z-20 max-w-4xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-black text-white drop-shadow-xl leading-tight animate-fade-in-up">
                The Food Chain Is Broken.
            </h2>
            <p class="mt-3 md:mt-6 text-lg text-gray-200 animate-fade-in delay-300">
                Your vegetables took 5 days, 6 hands, and 3 middlemen to reach you.
            </p>
            <div class="flex flex-wrap justify-center mt-8 gap-3 text-lg font-semibold animate-fade-in delay-500">
                <span class="bg-red-600/90 text-white px-4 py-2 rounded-full">🚚 Too Many Middlemen</span>
                <span class="bg-yellow-500/90 text-white px-4 py-2 rounded-full">💸 Excess Markups</span>
                <span class="bg-gray-800/80 text-white px-4 py-2 rounded-full">⏳ Long Shelf Time</span>
            </div>
        </div>
    </section>


    <!-- Animations -->
    @push('styles')
        <style>
            @keyframes fade-in-up {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in-up {
                animation: fade-in-up 0.8s ease-out forwards;
            }

            .animate-fade-in {
                animation: fade-in 1s ease-out forwards;
            }

            .delay-300 {
                animation-delay: 0.3s;
            }

            .delay-500 {
                animation-delay: 0.5s;
            }

            @keyframes fade-in {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }
        </style>
    @endpush

    <section class="bg-white py-20 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-4xl sm:text-5xl font-extrabold text-dark-brown mb-3">Daily Needs</h2>
            <p class="text-gray-600 max-w-xl mx-auto">
                Pick your favorite. Taste the diversity. Click any box to start shopping.
            </p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-2 md:gap-4 lg:gap-5">
            @foreach ($categories as $category)
                <a href="/shop/{{ $category->slug }}"
                    class="group relative bg-white border border-green-200 rounded-xl shadow hover:shadow-lg p-4 text-center transition duration-300 hover:scale-[1.03]">
                    <div class="w-14 h-14 mx-auto mb-3">
                        <img src="{{ asset('storage/' . $category->icon) }}" alt="{{ $category->name }} Icon"
                            class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-sm font-bold text-dark-brown group-hover:text-green-600">{{ $category->name }}</h3>
                </a>
            @endforeach
        </div>
    </section>



    <!-- Section 2A: The Spark of Hope (Shopper-Facing) -->
    <section class="relative overflow-hidden bg-gradient-to-br from-green-100 to-white text-center">
        <!-- Pattern -->
        <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <pattern id="farm-pattern" patternUnits="userSpaceOnUse" width="6" height="6">
                    <path d="M0,6 L6,0" stroke="#7c6f64" stroke-width="0.5" />
                </pattern>
                <rect width="100%" height="100%" fill="url(#farm-pattern)" />
            </svg>
        </div>

        <!-- Content -->
        <div class="relative z-10 py-16 md:py-20 lg:py-28 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
            <h2 class="text-2xl sm:text-4xl md:text-5xl font-extrabold text-green-800 drop-shadow-xl animate-slide-in">
                A New Era Begins from Your Backyard 🌾
            </h2>
            <p class="mt-3 md:mt-6 text-lg sm:text-xl text-dark-brown leading-relaxed animate-slide-in delay-300">
                The food revolution isn’t global — it’s <span
                    class="underline decoration-green-500 decoration-2">local</span>. Empower farmers, support your stores,
                and unlock freshness at your doorstep.
            </p>
            <p class="mt-3 md:mt-6 text-gray-600 italic text-base sm:text-lg animate-slide-in delay-500">
                “When you buy from a nearby store, you grow more than vegetables — you grow dignity.”
            </p>

            <a href="{{ route('store.view') }}"
                class="inline-block mt-4 md:mt-8 bg-green-600 hover:bg-green-700 text-white px-3 py-1 md:px-8 md:py-4 rounded-full font-semibold shadow-lg transition-all duration-300 transform hover:scale-105 animate-slide-in delay-700">
                Explore Local Stores Near You 🚛
            </a>
        </div>

        <!-- Wave -->
        <div class="absolute bottom-0 w-full overflow-hidden leading-[0] z-0">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-16">
                <path d="M0,0 C300,100 900,20 1200,80 L1200,120 L0,120 Z" fill="#ffffff" opacity="0.95" />
            </svg>
        </div>
    </section>

    <!-- Section 2B: Become a Store Manager -->
    <section class="relative bg-white py-12 md:py-16 lg:py-20 px-2 sm:px-4 lg:px-8 text-center">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-dark-brown mb-2 md:mb-4 animate-slide-in">
                Join Our Movement as a Store Manager 🧑‍💼
            </h2>
            <p class="text-lg text-gray-700 leading-relaxed animate-slide-in delay-300">
                Help us build a new supply chain. Manage online and offline orders from your area. Products are collected
                directly by our agents from local farmers — and you become the local hero.
            </p>
            <a href="/register/store-manager"
                class="inline-block mt-3 md:mt-6 lg:mt-8 bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 md:px-8 md:py-4 rounded-full font-semibold shadow-lg transition-transform transform hover:scale-105 animate-slide-in delay-700">
                Register as Store Manager 🌟
            </a>
        </div>
    </section>

    <!-- Section Animation Keyframes -->
    @push('styles')
        <style>
            @keyframes slide-in {
                0% {
                    transform: translateY(40px);
                    opacity: 0;
                }

                100% {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .animate-slide-in {
                animation: slide-in 0.8s ease-out forwards;
            }

            .delay-300 {
                animation-delay: 0.3s;
            }

            .delay-500 {
                animation-delay: 0.5s;
            }

            .delay-700 {
                animation-delay: 0.7s;
            }
        </style>
    @endpush

    <section class="bg-gradient-to-r from-white to-green-50 py-12 s:py-16 md:py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-2xl md:text-4xl font-extrabold text-dark-brown mb-4 md:mb-6">How It Works</h2>
            <ol class="space-y-2 sm:space-y-4 lg:space-y-6 text-left text-base md:text-lg text-gray-700">
                <ul class="space-y-2 text-base leading-relaxed text-gray-800">
                    <li>1️⃣ <strong>Farmers upload</strong> fresh, available products to the platform straight from their
                        fields.</li>
                    <li>2️⃣ <strong>Local agents</strong> collect the products from farmers and deliver them to nearby
                        stores.</li>
                    <li>3️⃣ <strong>Stores prepare</strong> the produce and make it available for local and nationwide
                        shoppers.</li>
                    <li>4️⃣ <strong>You browse and shop</strong> easily using your phone or laptop.</li>
                    <li>5️⃣ <strong>Pick up in-store</strong> without any delivery fee — or</li>
                    <li>6️⃣ <strong>Get home delivery</strong> at the lowest possible cost — often cheaper than a rickshaw
                        ride!</li>
                </ul>
                <div class="mt-6 text-center"> <a href="/agent/register"
                        class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-full shadow-lg transition duration-300 ease-in-out">
                        🌾Become a Local Agent & Empower Yourself </a> </div>
            </ol>
        </div>
    </section>
    <section class="bg-green-100 py-12 md:py-16 lg:py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-dark-brown mb-4">Empowering Women, Enriching
                Homes</h2>
            <p class="text-gray-700 max-w-xl mx-auto mb-6">
                Rural women are crafting beautiful, handmade products — rattan baskets, quilts, mats — adding art to your
                city home and income to their lives.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 md:gap-6">
                <!-- Example handcrafted item -->
                <div class="bg-white p-2 md:p-4 rounded-lg shadow text-center">
                    <img src="{{ asset('images/rattan-busket.jpeg') }}" alt="Rattan Product" class="mx-auto mb-2 rounded">
                    <h3 class="text-lg font-semibold text-dark-brown">Rattan Basket</h3>
                    <p class="text-sm text-gray-600">Woven by Sufia Begum, Bogura</p>
                </div>
            </div>
        </div>
    </section>
@endsection
