@extends('layouts.app')

@section('content')
<div class="container py-8">
    <h1 class="text-3xl font-bold mb-6">Manage Services</h1>
    <div class="mb-6">
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
            Add New Service
        </a>
    </div>
    <div class="dashboard-card">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services ?? [] as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->description }}</td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                    <td>
                        <!-- Actions removed as per request -->
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No services found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>
</div>
@endsection
