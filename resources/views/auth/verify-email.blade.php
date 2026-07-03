@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
    <h2 class="h5 mb-3 text-center">Verify your email</h2>
    <p class="text-muted small">
        Thanks for signing up! Please verify your email by clicking the link we just emailed you.
        If you didn't receive it, we'll gladly send another.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success py-2">A new verification link has been sent to your email.</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-dark btn-sm">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-muted">Log Out</button>
        </form>
    </div>
@endsection
