@extends('layouts.app')

@section('title', $person->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('persons.index') }}">People</a></li>
            <li class="breadcrumb-item active">{{ $person->name }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h1 class="h3 mb-1">
                        {{ $person->name }}
                        <span class="badge {{ $person->status === 'active' ? 'bg-success' : 'bg-secondary' }} align-middle">
                            {{ ucfirst($person->status) }}
                        </span>
                    </h1>
                    <div class="text-muted">
                        <span class="me-3"><i class="bi bi-telephone"></i> {{ $person->phone_1 ?: '—' }}</span>
                        @if ($person->phone_2)<span class="me-3">{{ $person->phone_2 }}</span>@endif
                        @if ($person->whatsapp)<span class="me-3"><i class="bi bi-whatsapp"></i> {{ $person->whatsapp }}</span>@endif
                        @if ($person->email)<span class="me-3"><i class="bi bi-envelope"></i> {{ $person->email }}</span>@endif
                    </div>
                </div>
                @can('edit customers')
                    <div class="d-flex gap-2">
                        <a href="{{ route('persons.edit', $person) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('persons.toggle', $person) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline-{{ $person->status === 'active' ? 'warning' : 'success' }} btn-sm">
                                {{ $person->status === 'active' ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
            @if ($person->notes)
                <hr>
                <p class="mb-0 text-muted"><strong>Notes:</strong> {{ $person->notes }}</p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">Linked Entities</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>Entity</th><th>Role</th><th>Primary Contact</th></tr>
                </thead>
                <tbody>
                    @forelse ($person->entities as $entity)
                        <tr>
                            <td><a href="{{ route('entities.show', $entity) }}" class="text-decoration-none">{{ $entity->name }}</a></td>
                            <td>{{ $entity->pivot->role }}</td>
                            <td>{!! $entity->pivot->is_primary_contact ? '<span class="badge bg-info text-dark">Primary</span>' : '—' !!}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted text-center py-3">Not linked to any entity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($person->branchesAsContact->isNotEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Branch Contact For</div>
            <ul class="list-group list-group-flush">
                @foreach ($person->branchesAsContact as $branch)
                    <li class="list-group-item">
                        {{ $branch->branch_name }}
                        @if ($branch->entity)
                            <span class="text-muted">— <a href="{{ route('entities.show', $branch->entity) }}" class="text-decoration-none">{{ $branch->entity->name }}</a></span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
