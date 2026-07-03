@extends('layouts.app')

@section('title', $entity->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item active">{{ $entity->name }}</li>
        </ol>
    </nav>

    @php
        $badge = ['active' => 'bg-success', 'inactive' => 'bg-secondary', 'blacklisted' => 'bg-danger'][$entity->status] ?? 'bg-secondary';
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h1 class="h3 mb-1">
                        {{ $entity->name }}
                        <span class="badge {{ $badge }} align-middle">{{ ucfirst($entity->status) }}</span>
                    </h1>
                    <div class="text-muted">
                        <span class="badge bg-light text-dark border me-2">{{ $entity->type }}</span>
                        @if ($entity->district)<span class="me-3"><i class="bi bi-geo-alt"></i> {{ $entity->district }}, {{ $entity->state }}</span>@endif
                        @if ($entity->phone_1)<span class="me-3"><i class="bi bi-telephone"></i> {{ $entity->phone_1 }}</span>@endif
                        @if ($entity->email)<span class="me-3"><i class="bi bi-envelope"></i> {{ $entity->email }}</span>@endif
                    </div>
                    @if ($entity->address)<div class="text-muted small mt-1">{{ $entity->address }}</div>@endif
                </div>
                @can('edit customers')
                    <div class="d-flex gap-2">
                        <a href="{{ route('entities.edit', $entity) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('entities.toggle', $entity) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline-{{ $entity->status === 'active' ? 'warning' : 'success' }} btn-sm">
                                {{ $entity->status === 'active' ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
            @if ($entity->notes)
                <hr>
                <p class="mb-0 text-muted"><strong>Notes:</strong> {{ $entity->notes }}</p>
            @endif
        </div>
    </div>

    <ul class="nav nav-tabs" id="entityTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="people-tab" data-bs-toggle="tab" data-bs-target="#people" type="button" role="tab">
                People ({{ $entity->persons->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="branches-tab" data-bs-toggle="tab" data-bs-target="#branches" type="button" role="tab">
                Branches ({{ $entity->branches->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="installations-tab" data-bs-toggle="tab" data-bs-target="#installations" type="button" role="tab">
                Installations ({{ $entity->installations->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content bg-white border border-top-0 rounded-bottom p-3 shadow-sm">
        <div class="tab-pane fade show active" id="people" role="tabpanel">
            @include('entities.partials.people')
        </div>
        <div class="tab-pane fade" id="branches" role="tabpanel">
            @include('entities.partials.branches')
        </div>
        <div class="tab-pane fade" id="installations" role="tabpanel">
            @include('entities.partials.installations')
        </div>
    </div>
@endsection
