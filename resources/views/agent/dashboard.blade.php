@extends('layouts.agent')

@section('content')
<div class="px-1 m:px-2 md:px-4 sm:px-6 lg:px-8 py-8 mb-24">

    <!-- Agent Notice Banner -->
    <div class="relative overflow-hidden rounded-lg bg-gradient-to-r from-yellow-50 via-white to-green-50 border border-green-200 shadow mb-6 animate-pulse">
        <div class="px-4 md:px-6 py-4 text-center">
            <h2 class="text-xl sm:text-2xl font-semibold text-yellow-800">📢 Agent Dashboard Features Coming Soon</h2>
            <p class="text-sm text-gray-600 mt-1">
                You’ll soon get realtime pickup updates, farmer verification tools, and smart tracking panels.
            </p>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-10">
        <x-dashboard.stat-card label="Your Farmers" :value="$farmerCount" icon="🌾" />
        <x-dashboard.stat-card label="Products Collected" :value="$productCount" icon="📦" />
    </div>

    <!-- Recent Activity Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-dashboard.recent-table title="Recent Farmers" :items="$recentFarmers" type="users" />
        <x-dashboard.recent-table title="Cash Payments" :items="$cashPays" type="cashpay" />
    </div>

</div>
@endsection
