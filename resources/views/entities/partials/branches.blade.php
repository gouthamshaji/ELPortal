@if (auth()->user()->can('create customers') && Route::has('branches.create'))
    <div class="mb-3">
        <a href="{{ route('branches.create', $entity) }}" class="btn btn-sm btn-dark">
            <i class="bi bi-plus-lg"></i> Add Branch
        </a>
    </div>
@endif

<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Branch</th><th>Contact Person</th><th>Phone</th><th>Status</th><th class="text-end"></th></tr>
        </thead>
        <tbody>
            @forelse ($entity->branches as $branch)
                <tr>
                    <td class="fw-semibold">{{ $branch->branch_name }}</td>
                    <td>
                        @if ($branch->contactPerson)
                            <a href="{{ route('persons.show', $branch->contactPerson) }}" class="text-decoration-none">{{ $branch->contactPerson->name }}</a>
                        @else — @endif
                    </td>
                    <td>{{ $branch->phone_1 ?: '—' }}</td>
                    <td>
                        <span class="badge {{ $branch->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($branch->status) }}</span>
                    </td>
                    <td class="text-end">
                        @if (auth()->user()->can('edit customers') && Route::has('branches.edit'))
                            <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('branches.toggle', $branch) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $branch->status === 'active' ? 'warning' : 'success' }}">
                                    {{ $branch->status === 'active' ? 'Disable' : 'Enable' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted text-center py-3">No branches yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
