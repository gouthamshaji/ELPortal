@extends('layouts.app')

@section('title', 'Entities')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Entities</h1>
        @can('create customers')
            <a href="{{ route('entities.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg"></i> New Entity
            </a>
        @endcan
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search name, district, phone...">
        </div>
        <div class="col-6 col-md-2">
            <select name="type" class="form-select" onchange="this.form.submit()">
                <option value="">All types</option>
                @foreach (['Lab', 'Hospital', 'Clinic', 'Other'] as $t)
                    <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                <option value="blacklisted" @selected($status === 'blacklisted')>Blacklisted</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-dark">Search</button>
            @if ($q !== '' || $status || $type)
                <a href="{{ route('entities.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>District</th>
                        <th>Branches</th>
                        <th>People</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entities as $entity)
                        <tr>
                            <td>
                                <a href="{{ route('entities.show', $entity) }}" class="fw-semibold text-decoration-none">
                                    {{ $entity->name }}
                                </a>
                            </td>
                            <td>{{ $entity->type }}</td>
                            <td>{{ $entity->district ?: '—' }}</td>
                            <td>{{ $entity->branches_count }}</td>
                            <td>{{ $entity->persons_count }}</td>
                            <td>
                                @php
                                    $badge = ['active' => 'bg-success', 'inactive' => 'bg-secondary', 'blacklisted' => 'bg-danger'][$entity->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badge }}">{{ ucfirst($entity->status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('entities.show', $entity) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @can('edit customers')
                                    <a href="{{ route('entities.edit', $entity) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('entities.toggle', $entity) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $entity->status === 'active' ? 'warning' : 'success' }}">
                                            {{ $entity->status === 'active' ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No entities found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $entities->links() }}
    </div>
@endsection
