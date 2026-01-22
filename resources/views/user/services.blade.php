@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-6xl">
    <!-- Header Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Our Laundry Services</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Choose from our premium laundry services. Fast, reliable, and affordable cleaning for all your needs.</p>
    </div>

    <!-- Services Grid -->
    <div class="services-grid mb-12">
        @foreach($services as $service)
        <div class="service-type">
            <!-- Service Header -->
            <div class="bg-gradient-primary text-white p-6 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold">{{ $service->name }}</h2>
                    <div class="text-right">
                        <p class="text-3xl font-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                        <p class="text-sm opacity-90">per kg</p>
                    </div>
                </div>
            </div>

            <!-- Service Content -->
            <div class="p-6">
                <p class="text-gray-600 mb-6 leading-relaxed">{{ $service->description }}</p>

                <!-- Order Form -->
                <form action="{{ route('user.createOrder') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                    <div class="form-group">
                        <label for="quantity_{{ $service->id }}" class="form-label">
                            Quantity (kg)
                        </label>
                        <div class="relative">
                            <input type="number"
                                   name="quantity"
                                   id="quantity_{{ $service->id }}"
                                   min="1"
                                   step="0.5"
                                   class="form-input text-center text-lg font-semibold"
                                   placeholder="0"
                                   required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-secondary btn-full">
                        <i class="fas fa-shopping-cart mr-2"></i>Order Now
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Back Button -->
    <div class="flex justify-center">
        <a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
</div>
@endsection
