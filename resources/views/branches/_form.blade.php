@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="branch_name" class="form-label">Branch Name <span class="text-danger">*</span></label>
        <input type="text" id="branch_name" name="branch_name" value="{{ old('branch_name', $branch->branch_name) }}"
               class="form-control @error('branch_name') is-invalid @enderror" required autofocus>
        @error('branch_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" @selected(old('status', $branch->status) === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $branch->status) === 'inactive')>Inactive</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="contact_person_id" class="form-label">Contact Person</label>
        <select id="contact_person_id" name="contact_person_id" class="form-select @error('contact_person_id') is-invalid @enderror">
            <option value="">None</option>
            @foreach ($persons as $p)
                <option value="{{ $p->id }}" @selected((string) old('contact_person_id', $branch->contact_person_id) === (string) $p->id)>
                    {{ $p->name }}{{ $p->phone_1 ? ' — '.$p->phone_1 : '' }}
                </option>
            @endforeach
        </select>
        @error('contact_person_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="phone_1" class="form-label">Phone</label>
        <input type="text" id="phone_1" name="phone_1" value="{{ old('phone_1', $branch->phone_1) }}"
               class="form-control @error('phone_1') is-invalid @enderror">
        @error('phone_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea id="address" name="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $branch->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-dark">{{ $submitLabel ?? 'Save' }}</button>
    <a href="{{ route('entities.show', $entity) }}" class="btn btn-outline-secondary">Cancel</a>
</div>
