@extends('layouts.admin')

@section('title', 'Advanced Analytics')
@section('header', 'Analytics Dashboard')
@section('subheader', 'Comprehensive sales and business insights')

@section('content')
<div class="space-y-6">
    <!-- Sales Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-sm p-6 text-white">
            <p class="text-sm opacity-90">Today's Sales</p>
            <p class="text-2xl font-bold">Rp {{ number_format($salesData['today'], 0, ',', '.') }}</p>
            <p class="text-xs mt-2 opacity-75">Updated just now</p>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-sm p-6 text-white">
            <p class="text-sm opacity-90">This Week</p>
            <p class="text-2xl font-bold">Rp {{ number_format($salesData['week'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl shadow-sm p-6 text-white">
            <p class="text-sm opacity-90">This Month</p>
            <p class="text-2xl font-bold">Rp {{ number_format($salesData['month'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-gradient-to-r from-black to-gray-800 rounded-xl shadow-sm p-6 text-white">
            <p class="text-sm opacity-90">This Year</p>
            <p class="text-2xl font-bold">Rp {{ number_format($salesData['year'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Monthly Revenue</h3>
            <canvas id="revenueChart" height="250"></canvas>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Daily Visitors (Last 7 Days)</h3>
            <canvas id="visitorsChart" height="250"></canvas>
        </div>
    </div>

    <!-- Customer & Product Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Customer Insights</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Customers</span>
                    <span class="font-bold text-xl">{{ number_format($customerStats['total_customers']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">New Customers (This Month)</span>
                    <span class="font-bold text-green-600">+{{ number_format($customerStats['new_customers']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Repeat Customers</span>
                    <span class="font-bold">{{ number_format($customerStats['repeat_customers']) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Retention Rate</span>
                    <span class="font-bold">
                        {{ $customerStats['total_customers'] > 0 ? round(($customerStats['repeat_customers'] / $customerStats['total_customers']) * 100) : 0 }}%
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-lg mb-4">Category Distribution</h3>
            <canvas id="categoryChart" height="200"></canvas>
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-lg">Top Selling Products (This Month)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="text-center px-6 py-3 text-xs font-medium text-gray-500 uppercase">Units Sold</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-gray-500 uppercase">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($topProducts as $product)
                    <tr>
                        <td class="px-6 py-4 text-sm">{{ $product->product_name }}</td>
                        <td class="px-6 py-4 text-sm text-center font-semibold">{{ $product->total_sold }}</td>
                        <td class="px-6 py-4 text-sm text-right">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('admin.analytics.export', ['type' => 'sales']) }}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
            Export Sales Report
        </a>
        <a href="{{ route('admin.analytics.export', ['type' => 'products']) }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            Export Products Report
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyRevenue->pluck('month')->map(function($m) { return date('M', mktime(0,0,0,$m,1)); })) !!},
            datasets: [{
                label: 'Revenue (Rp)',
                data: {!! json_encode($monthlyRevenue->pluck('revenue')) !!},
                borderColor: 'rgb(0, 0, 0)',
                backgroundColor: 'rgba(0, 0, 0, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Visitors Chart
    const visitorsCtx = document.getElementById('visitorsChart').getContext('2d');
    new Chart(visitorsCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($dailyVisitors)) !!},
            datasets: [{
                label: 'Visitors',
                data: {!! json_encode(array_values($dailyVisitors)) !!},
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryPerformance->pluck('category')) !!},
            datasets: [{
                data: {!! json_encode($categoryPerformance->pluck('total_products')) !!},
                backgroundColor: ['#000000', '#333333', '#666666', '#999999', '#CCCCCC'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
</script>
@endsection
