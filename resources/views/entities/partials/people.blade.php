@if (auth()->user()->can('edit customers') && Route::has('entities.persons.attach'))
    <div class="mb-3">
        <button class="btn btn-sm btn-dark" type="button" data-bs-toggle="collapse" data-bs-target="#linkPersonForm">
            <i class="bi bi-link-45deg"></i> Link a Person
        </button>
        <div class="collapse mt-3 {{ $errors->has('person_id') ? 'show' : '' }}" id="linkPersonForm">
            <form method="POST" action="{{ route('entities.persons.attach', $entity) }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label small">Person</label>
                    <select name="person_id" class="form-select @error('person_id') is-invalid @enderror">
                        <option value="">Select a person...</option>
                        @foreach ($allPersons as $p)
                            <option value="{{ $p->id }}" @selected(old('person_id') == $p->id)>
                                {{ $p->name }}{{ $p->phone_1 ? ' — '.$p->phone_1 : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('person_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Role</label>
                    <select name="role" class="form-select">
                        @foreach (['Owner', 'Partner', 'Manager', 'Technician', 'Doctor', 'Other'] as $r)
                            <option value="{{ $r }}" @selected(old('role') === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 form-check ms-2">
                    <input type="checkbox" class="form-check-input" name="is_primary_contact" id="is_primary_contact" value="1">
                    <label class="form-check-label small" for="is_primary_contact">Primary contact</label>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-primary btn-sm w-100">Link</button>
                </div>
            </form>
            <p class="small text-muted mt-2 mb-0">
                Person not listed?
                @if (Route::has('persons.create'))
                    <a href="{{ route('persons.create') }}">Create a new person</a> first.
                @endif
            </p>
        </div>
    </div>
@endif

<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th>Name</th><th>Role</th><th>Phone</th><th>Primary</th><th class="text-end"></th></tr>
        </thead>
        <tbody>
            @forelse ($entity->persons as $person)
                <tr>
                    <td><a href="{{ route('persons.show', $person) }}" class="text-decoration-none">{{ $person->name }}</a></td>
                    <td>{{ $person->pivot->role }}</td>
                    <td>{{ $person->phone_1 ?: '—' }}</td>
                    <td>{!! $person->pivot->is_primary_contact ? '<span class="badge bg-info text-dark">Primary</span>' : '—' !!}</td>
                    <td class="text-end">
                        @if (auth()->user()->can('edit customers') && Route::has('entities.persons.detach'))
                            <form method="POST" action="{{ route('entities.persons.detach', [$entity, $person]) }}"
                                  onsubmit="return confirm('Unlink this person from the entity?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Unlink</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted text-center py-3">No people linked yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
