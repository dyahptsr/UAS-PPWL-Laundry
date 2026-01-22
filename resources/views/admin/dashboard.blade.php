@extends('layouts.app')

@section('content')
<div class="container py-8">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <!-- Statistics Cards -->
    <div class="stats mb-8">
        <div class="dashboard-card">
            <h3 class="dashboard-card-title">Total Orders</h3>
            <p class="text-3xl font-bold text-primary">{{ $totalOrders }}</p>
            <p class="text-gray-600">All time orders</p>
        </div>

        <div class="dashboard-card">
            <h3 class="dashboard-card-title">Total Users</h3>
            <p class="text-3xl font-bold text-primary">{{ $totalUsers }}</p>
            <p class="text-gray-600">Registered customers</p>
        </div>

        <div class="dashboard-card">
            <h3 class="dashboard-card-title">Total Services</h3>
            <p class="text-3xl font-bold text-primary">{{ $totalServices }}</p>
            <p class="text-gray-600">Available services</p>
        </div>

        <div class="dashboard-card">
            <h3 class="dashboard-card-title">Pending Orders</h3>
            <p class="text-3xl font-bold text-primary">{{ $pendingOrders }}</p>
            <p class="text-gray-600">Require attention</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-card mb-6">
        <h2 class="dashboard-card-title">Quick Actions</h2>
        <div class="quick-actions">
            <a href="{{ route('admin.services.index') }}" class="btn btn-primary">
                Manage Services
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">
                View Orders
            </a>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-primary">
                View Payments
            </a>
        </div>
    </div>
@endsection
