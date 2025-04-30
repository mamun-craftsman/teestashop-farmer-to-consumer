@extends('layouts.admin')

@section('content')
<div class="px-1 m:px-2 md:px-4 sm:px-6 lg:px-8 py-8 mb-24">

    <!-- Notification Banner -->
    <div class="relative overflow-hidden rounded-lg bg-gradient-to-r from-green-100 via-white to-green-50 border border-green-200 shadow mb-6 animate-pulse">
        <div class="px-4 md:px-6 py-4 text-center">
            <h2 class="text-xl sm:text-2xl font-semibold text-green-800">🔔 Realtime Notifications & Profile Update Coming Soon!</h2>
            <p class="text-sm text-gray-600 mt-1">We’re preparing to bring live alerts and dynamic profile management. Stay tuned!</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 md:gap-4">
        <x-dashboard.stat-card label="Total Farmers" :value="$total['farmers']" icon="👨‍🌾" />
        <x-dashboard.stat-card label="Total Consumers" :value="$total['consumers']" icon="🛒" />
        <x-dashboard.stat-card label="Small Businesses" :value="$total['smallBusinesses']" icon="🏪" />
        <x-dashboard.stat-card label="Medium Businesses" :value="$total['mediumBusinesses']" icon="🏢" />
        <x-dashboard.stat-card label="Total Products" :value="$total['products']" icon="📦" />
        <x-dashboard.stat-card label="Categories" :value="$total['categories']" icon="📁" />
        <x-dashboard.stat-card label="Subcategories" :value="$total['subcategories']" icon="📂" />
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 md:gap-8 mt-10">
        <x-dashboard.chart-card title="Orders per Day" label="Orders Per Day" chart-id="ordersChart" />
        <x-dashboard.chart-card title="Products Per Day" chart-id="productsChart" />
        <x-dashboard.chart-card title="Farmers Per Day" chart-id="farmersChart" />
        <x-dashboard.chart-card title="Consumers Per Day" chart-id="consumersChart" />
    </div>

    <!-- Recent Tables -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
        <x-dashboard.recent-table title="Recent Orders" :items="$recentOrders" type="orders" />
        <x-dashboard.recent-table title="Recent Farmers" :items="$recentFarmers" type="users" />
        <x-dashboard.recent-table title="Recent Consumers" :items="$recentConsumers" type="users" />
        <x-dashboard.recent-table title="Recent Products" :items="$recentProducts" type="products" />
    </div>
</div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartOptions = {
        type: 'line',
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true },
                x: { ticks: { autoSkip: false, maxRotation: 45, minRotation: 45 } }
            }
        }
    };

    const days = @json($days);

    new Chart(document.getElementById('ordersChart'), {
        ...chartOptions,
        data: {
            labels: days,
            datasets: [{ data: Object.values(@json($orderPerDay)), borderColor: '#10b981', tension: 0.4 }]
        }
    });

    new Chart(document.getElementById('productsChart'), {
        ...chartOptions,
        data: {
            labels: days,
            datasets: [{ data: Object.values(@json($productPerDay)), borderColor: '#6366f1', tension: 0.4 }]
        }
    });

    new Chart(document.getElementById('farmersChart'), {
        ...chartOptions,
        data: {
            labels: days,
            datasets: [{ data: Object.values(@json($farmerPerDay)), borderColor: '#f59e0b', tension: 0.4 }]
        }
    });

    new Chart(document.getElementById('consumersChart'), {
        ...chartOptions,
        data: {
            labels: days,
            datasets: [{ data: Object.values(@json($consumerPerDay)), borderColor: '#ef4444', tension: 0.4 }]
        }
    });
</script>
@endpush

