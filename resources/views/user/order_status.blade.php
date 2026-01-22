@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-4xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Order Status</h1>
        <p class="text-lg text-gray-600">Track your laundry order progress in real-time</p>
    </div>

    <!-- Order Status Card -->
    <div class="dashboard-card mb-8">
        <!-- Status Header -->
        <div class="bg-gradient-primary p-8 text-white rounded-t-lg">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Order #{{ $order->id }}</h2>
                    <p class="opacity-90">{{ $order->service->name }} - {{ $order->quantity }} kg</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold mb-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                    <div class="text-sm opacity-90">Total Amount</div>
                </div>
            </div>
        </div>

        <!-- Status Progress -->
        <div class="p-8">
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-900">Order Progress</h3>
                    @if($order->status == 'pending')
                        <span class="badge badge-warning">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status == 'processing')
                        <span class="badge badge-primary">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status == 'completed')
                        <span class="badge badge-success">{{ ucfirst($order->status) }}</span>
                    @else
                        <span class="badge badge-error">{{ ucfirst($order->status) }}</span>
                    @endif
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-gray-200 rounded-full h-3 mb-4">
                    <div class="h-3 rounded-full transition-all duration-500
                        @if($order->status == 'pending') bg-yellow-500 w-1/4
                        @elseif($order->status == 'processing') bg-blue-500 w-2/3
                        @elseif($order->status == 'completed') bg-green-500 w-full
                        @else bg-red-500 w-1/4
                        @endif"></div>
                </div>

                <!-- Status Steps -->
                <div class="order-timeline">
                    <div class="timeline-item @if($order->status == 'pending' || $order->status == 'processing' || $order->status == 'completed') active @endif">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">{{ $order->created_at->format('d M') }}</div>
                            <div class="timeline-status">Order Placed</div>
                        </div>
                    </div>

                    <div class="timeline-item @if($order->status == 'processing' || $order->status == 'completed') active @elseif($order->status == 'pending') active @endif">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">In Progress</div>
                            <div class="timeline-status">Processing</div>
                        </div>
                    </div>

                    <div class="timeline-item @if($order->status == 'completed') active @endif">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">Pickup Ready</div>
                            <div class="timeline-status">Ready</div>
                        </div>
                    </div>

                    <div class="timeline-item @if($order->status == 'completed') active @endif">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">Finished</div>
                            <div class="timeline-status">Completed</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Order Information</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Service Type:</span>
                            <span class="font-medium text-gray-900">{{ $order->service->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Quantity:</span>
                            <span class="font-medium text-gray-900">{{ $order->quantity }} kg</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order Date:</span>
                            <span class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        @if($order->updated_at != $order->created_at)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium text-gray-900">{{ $order->updated_at->format('d M Y, H:i') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Payment Information</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Amount:</span>
                            <span class="font-bold text-green-600 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Payment Status:</span>
                            <span class="font-medium
                                @if($order->payment && $order->payment->status == 'completed') text-green-600
                                @elseif($order->payment && $order->payment->status == 'pending') text-yellow-600
                                @else text-red-600
                                @endif">
                                @if($order->payment)
                                    {{ ucfirst($order->payment->status) }}
                                @else
                                    Not Paid
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @if($order->status == 'pending')
                <a href="{{ route('user.payment', $order) }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-credit-card mr-2"></i>Pay Now
                </a>
                @endif

                <a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
