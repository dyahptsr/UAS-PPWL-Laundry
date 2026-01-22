@extends('layouts.app')

@section('content')
<div class="container py-8">
    <h1 class="text-3xl font-bold mb-6">Manage Payments</h1>
    <div class="dashboard-card">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Service</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td>{{ $payment->order->user->name }}</td>
                    <td>{{ $payment->order->service->name }}</td>
                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($payment->payment_method) }}</td>
                    <td>
                        @if($payment->status == 'completed')
                            <span class="badge badge-success">{{ ucfirst($payment->status) }}</span>
                        @elseif($payment->status == 'pending')
                            <span class="badge badge-warning">{{ ucfirst($payment->status) }}</span>
                        @else
                            <span class="badge badge-error">{{ ucfirst($payment->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $payment->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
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
