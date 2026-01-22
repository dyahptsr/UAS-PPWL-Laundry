@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg p-6 mb-8 shadow-lg">
        <h1 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
        <p class="text-lg opacity-90">Manage your laundry orders and track their status here.</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats mb-8">
        <div class="dashboard-card">
            <h2 class="dashboard-card-title text-blue-600">Total Orders</h2>
            <p class="text-4xl font-bold text-gray-900">{{ $orders->count() }}</p>
        </div>
        <div class="dashboard-card">
            <h2 class="dashboard-card-title text-green-600">Completed Orders</h2>
            <p class="text-4xl font-bold text-gray-900">{{ $orders->where('status', 'completed')->count() }}</p>
        </div>
        <div class="dashboard-card">
            <h2 class="dashboard-card-title text-yellow-600">Pending Orders</h2>
            <p class="text-4xl font-bold text-gray-900">{{ $orders->where('status', 'pending')->count() }}</p>
        </div>
    </div>

    <!-- Action Button -->
    <div class="mb-8">
        <a href="{{ route('user.services') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus mr-2"></i>Browse Services & Place New Order
        </a>
    </div>

    <!-- Recent Orders -->
    <h2 class="text-2xl font-semibold mb-6 text-gray-900">My Recent Orders</h2>
    @if($orders->count() > 0)
    <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
        <table class="table table-striped">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $order->service->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $order->quantity }}</td>
                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($order->status == 'pending')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 bg-yellow-100 text-yellow-800 rounded-full">{{ ucfirst($order->status) }}</span>
                        @elseif($order->status == 'processing')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 bg-blue-100 text-blue-800 rounded-full">{{ ucfirst($order->status) }}</span>
                        @elseif($order->status == 'completed')
                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 bg-green-100 text-green-800 rounded-full">{{ ucfirst($order->status) }}</span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 bg-red-100 text-red-800 rounded-full">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('user.orderStatus', $order->id) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-600 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <i class="fas fa-eye mr-1"></i>View Details
                            </a>
                            @if($order->status == 'pending' && !$order->payment)
                            <a href="{{ route('user.payment', $order) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-green-600 bg-green-100 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                <i class="fas fa-credit-card mr-1"></i>Pay Now
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-12">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-600 text-lg">You have no orders yet.</p>
        <p class="text-gray-500 mt-2">Start by browsing our services and placing your first order!</p>
    </div>
    @endif
</div>
@endsection
