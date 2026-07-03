@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <h2 class="h5 mb-3 text-center">Reset your password</h2>
    <p class="text-muted small">Enter your email and we'll send a password reset link.</p>

    @if (session('status'))
        <div class="alert alert-success py-2">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-dark">Email Password Reset Link</button>
        </div>

        <div class="text-center mt-3">
            <a class="small text-muted" href="{{ route('login') }}">Back to log in</a>
        </div>
    </form>
@endsection
