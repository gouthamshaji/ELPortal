@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Welcome, {{ Auth::user()->name }}</h1>
            <p class="text-muted mb-0">
                Role: <span class="badge bg-secondary">{{ Auth::user()->getRoleNames()->first() ?? 'No role' }}</span>
            </p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Entities</div>
                    <div class="h3 mb-0">{{ $entityCount ?? '—' }}</div>
                    @if (Route::has('entities.index'))
                        <a href="{{ route('entities.index') }}" class="stretched-link small">View all</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">People</div>
                    <div class="h3 mb-0">{{ $personCount ?? '—' }}</div>
                    @if (Route::has('persons.index'))
                        <a href="{{ route('persons.index') }}" class="stretched-link small">View all</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Branches</div>
                    <div class="h3 mb-0">{{ $branchCount ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-3">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">AMC Expiring (30d)</div>
                    <div class="h3 mb-0 text-warning">{{ $expiringIn30 ?? '—' }}</div>
                    @if (Route::has('amc.tracker'))
                        <a href="{{ route('amc.tracker', ['filter' => 'exp30']) }}" class="stretched-link small">View tracker</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-danger border-3">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">AMC Expired</div>
                    <div class="h3 mb-0 text-danger">{{ $expiredCount ?? '—' }}</div>
                    @if (Route::has('amc.tracker'))
                        <a href="{{ route('amc.tracker', ['filter' => 'expired']) }}" class="stretched-link small">View tracker</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-3">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Collected Today</div>
                    <div class="h3 mb-0">₹{{ number_format((float) ($collectedToday ?? 0), 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h2 class="h6 text-uppercase text-muted">Quick actions</h2>
            <div class="d-flex flex-wrap gap-2">
                @can('create customers')
                    @if (Route::has('entities.create'))
                        <a href="{{ route('entities.create') }}" class="btn btn-dark btn-sm">
                            <i class="bi bi-plus-lg"></i> New Entity
                        </a>
                    @endif
                    @if (Route::has('persons.create'))
                        <a href="{{ route('persons.create') }}" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-plus-lg"></i> New Person
                        </a>
                    @endif
                @endcan
            </div>
        </div>
    </div>
@endsection
