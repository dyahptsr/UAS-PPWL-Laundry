@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-primary rounded-full mb-6">
            <i class="fas fa-credit-card text-3xl text-white"></i>
        </div>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Complete Your Payment</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Secure and easy payment for your laundry order. Choose your preferred payment method below.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
            <div class="dashboard-card shadow-xl">
                <!-- Order Header -->
                <div class="bg-gradient-primary p-8 text-white rounded-t-lg relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-3xl font-bold mb-2">Order Summary</h2>
                                <p class="text-lg opacity-90">Order #{{ $order->id }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-4xl font-bold mb-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                                <div class="text-sm opacity-90">Total Amount</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="p-8">
                    <!-- Service Information -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                            Order Information
                        </h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Service:</span>
                                    <span class="text-gray-900">{{ $order->service->name }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Quantity:</span>
                                    <span class="text-gray-900">{{ $order->quantity }} kg</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-gray-700">Price per kg:</span>
                                    <span class="text-gray-900">Rp {{ number_format($order->service->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Status -->
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-clock text-yellow-600 mr-3"></i>
                            Order Status
                        </h3>
                        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border border-yellow-200 p-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-20 h-20 bg-yellow-500 rounded-full flex items-center justify-center shadow-lg">
                                        <i class="fas fa-clock text-3xl text-white"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-bold text-gray-900">Payment Pending</h4>
                                        <p class="text-gray-700">Please complete your payment to proceed with the order</p>
                                        <div class="flex items-center mt-2">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                                Awaiting Payment
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="hidden md:block">
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Order placed on</p>
                                        <p class="font-semibold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Amount Highlight -->
                    <div class="bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 rounded-xl p-8 text-white text-center shadow-lg">
                        <div class="mb-6">
                            <div class="flex items-center justify-center mb-2">
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-calculator text-xl"></i>
                                </div>
                                <div class="text-left">
                                    <h3 class="text-xl font-bold mb-1">Total Amount</h3>
                                    <p class="text-green-100 text-sm">Amount to be paid</p>
                                </div>
                            </div>
                        </div>
                        <div class="mb-6">
                            <div class="text-6xl font-bold price-text">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="flex items-center justify-center space-x-2 text-green-100">
                            <i class="fas fa-shield-alt text-lg"></i>
                            <span class="text-sm font-medium">Secure Payment Guaranteed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="lg:col-span-1">
            <div class="dashboard-card shadow-xl sticky top-8">
                <div class="bg-gradient-primary p-6 text-white rounded-t-lg text-center">
                    <i class="fas fa-wallet text-3xl mb-2"></i>
                    <h3 class="text-2xl font-bold">Payment Method</h3>
                    <p class="text-sm opacity-90">Select your preferred payment option</p>
                </div>

                <div class="p-6">
                    <form action="{{ route('user.processPayment', $order) }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Payment Method Selection -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-4 text-center">Choose Payment Method</label>
                            <div class="space-y-4">
                                <label class="payment-method-option">
                                    <input type="radio" name="payment_method" value="cash" class="payment-radio" required>
                                    <div class="payment-content">
                                        <div class="payment-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="payment-details">
                                            <p class="payment-title">Cash Payment</p>
                                            <p class="payment-subtitle">Pay at counter</p>
                                        </div>
                                        <div class="payment-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-method-option">
                                    <input type="radio" name="payment_method" value="card" class="payment-radio">
                                    <div class="payment-content">
                                        <div class="payment-icon">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="payment-details">
                                            <p class="payment-title">Card Payment</p>
                                            <p class="payment-subtitle">Credit/Debit card</p>
                                        </div>
                                        <div class="payment-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-method-option">
                                    <input type="radio" name="payment_method" value="online" class="payment-radio">
                                    <div class="payment-content">
                                        <div class="payment-icon">
                                            <i class="fas fa-mobile-alt"></i>
                                        </div>
                                        <div class="payment-details">
                                            <p class="payment-title">Online Payment</p>
                                            <p class="payment-subtitle">Digital wallet</p>
                                        </div>
                                        <div class="payment-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Pay Button -->
                        <button type="submit" class="btn btn-secondary btn-full text-lg py-4 font-bold">
                            <i class="fas fa-lock mr-2"></i>Complete Payment
                            <div class="text-sm font-normal mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                        </button>
                    </form>

                    <!-- Security Notice -->
                    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-green-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Secure Payment</p>
                                <p class="text-xs text-green-600">Your payment information is protected</p>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel Button -->
                    <div class="mt-4">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-full">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-method-option {
    display: block;
    position: relative;
    cursor: pointer;
}

.payment-radio {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.payment-content {
    display: flex;
    align-items: center;
    padding: 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    transition: all 0.3s ease;
    background: white;
}

.payment-method-option:hover .payment-content {
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.payment-radio:checked + .payment-content {
    border-color: #10b981;
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
}

.payment-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #e5e7eb, #d1d5db);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
    color: #6b7280;
    transition: all 0.3s ease;
}

.payment-radio:checked + .payment-content .payment-icon {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    transform: scale(1.1);
}

.payment-details {
    flex: 1;
}

.payment-title {
    font-weight: 600;
    color: #111827;
    margin: 0;
    font-size: 16px;
}

.payment-subtitle {
    color: #6b7280;
    margin: 4px 0 0 0;
    font-size: 14px;
}

.payment-check {
    width: 24px;
    height: 24px;
    border: 2px solid #d1d5db;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    background: white;
    transition: all 0.3s ease;
}

.payment-radio:checked + .payment-content .payment-check {
    background: #10b981;
    border-color: #10b981;
    color: white;
}

.price-text {
    color: black;
    text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5);
    font-weight: 900;
}
</style>
@endsection
