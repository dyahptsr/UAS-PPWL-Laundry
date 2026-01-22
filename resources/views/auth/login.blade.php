@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-bubble"></div>
    <div class="auth-bubble"></div>
    <div class="auth-bubble"></div>
    <div class="auth-bubble"></div>
    <div class="auth-card">
        <div class="auth-header">
            <h2>Sign in to your account</h2>
        </div>
        <div class="auth-body">
            <form class="auth-form" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="auth-form-group">
                    <label for="email" class="auth-label">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="auth-input @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}">
                    @error('email')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label for="password" class="auth-label">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="auth-input @error('password') is-invalid @enderror" placeholder="Password">
                    @error('password')
                        <p class="auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="auth-checkbox">
                    <input id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Remember me</label>
                </div>

                <div class="auth-actions">
                    <button type="submit" class="btn btn-primary btn-sm btn-full">
                        Sign in
                    </button>
                </div>
            </form>
        </div>
        <div class="auth-footer">
            <p>
                Don't have an account?
                <a href="{{ route('register') }}" class="auth-btn-link">Create one here</a>
            </p>
            @if (Route::has('password.request'))
                <p>
                    <a href="{{ route('password.request') }}" class="auth-btn-link">Forgot your password?</a>
                </p>
            @endif
        </div>
    </div>
</div>
@endsection
