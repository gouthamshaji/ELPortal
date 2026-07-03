@extends('layouts.app')

@section('title', 'People')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">People</h1>
        @can('create customers')
            <a href="{{ route('persons.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg"></i> New Person
            </a>
        @endcan
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search name, phone, email...">
        </div>
        <div class="col-6 col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-dark">Search</button>
            @if ($q !== '' || $status)
                <a href="{{ route('persons.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>WhatsApp</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($persons as $person)
                        <tr>
                            <td>
                                <a href="{{ route('persons.show', $person) }}" class="fw-semibold text-decoration-none">
                                    {{ $person->name }}
                                </a>
                            </td>
                            <td>{{ $person->phone_1 ?: '—' }}</td>
                            <td>{{ $person->whatsapp ?: '—' }}</td>
                            <td>{{ $person->email ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $person->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($person->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('persons.show', $person) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @can('edit customers')
                                    <a href="{{ route('persons.edit', $person) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('persons.toggle', $person) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $person->status === 'active' ? 'warning' : 'success' }}">
                                            {{ $person->status === 'active' ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No people found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $persons->links() }}
    </div>
@endsection
