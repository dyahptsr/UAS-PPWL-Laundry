@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-bubble"></div>
    <div class="auth-bubble"></div>
    <div class="auth-bubble"></div>
    <div class="auth-bubble"></div>
    <div class="auth-card">
        <div class="auth-header">
            <h2>Create your account</h2>
        </div>
        <div class="auth-body">
            <form class="auth-form" method="POST" action="{{ route('register') }}">
                @csrf

                <div class="auth-form-group">
                    <label for="name" class="auth-label">Full Name</label>
                    <input id="name" name="name" type="text" autocomplete="name" required class="auth-input @error('name') is-invalid @enderror" placeholder="Full Name" value="{{ old('name') }}">
                    @error('name')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="email" class="auth-label">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="auth-input @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}">
                    @error('email')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="password" class="auth-label">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="auth-input @error('password') is-invalid @enderror" placeholder="Password">
                    @error('password')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="password_confirmation" class="auth-label">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="auth-input" placeholder="Confirm Password">
                </div>

                <div class="auth-actions">
                    <button type="submit" class="btn btn-primary btn-sm btn-full">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
        <div class="auth-footer">
            <p>
                Already have an account?
                <a href="{{ route('login') }}" class="auth-btn-link">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
