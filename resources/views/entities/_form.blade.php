@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label">Entity Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $entity->name) }}"
               class="form-control @error('name') is-invalid @enderror" required autofocus>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="type" class="form-label">Type</label>
        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
            @foreach (['Lab', 'Hospital', 'Clinic', 'Other'] as $type)
                <option value="{{ $type }}" @selected(old('type', $entity->type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="phone_1" class="form-label">Phone 1</label>
        <input type="text" id="phone_1" name="phone_1" value="{{ old('phone_1', $entity->phone_1) }}"
               class="form-control @error('phone_1') is-invalid @enderror">
        @error('phone_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="phone_2" class="form-label">Phone 2</label>
        <input type="text" id="phone_2" name="phone_2" value="{{ old('phone_2', $entity->phone_2) }}"
               class="form-control @error('phone_2') is-invalid @enderror">
        @error('phone_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $entity->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="district" class="form-label">District</label>
        <input type="text" id="district" name="district" value="{{ old('district', $entity->district) }}"
               class="form-control @error('district') is-invalid @enderror">
        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="state" class="form-label">State</label>
        <input type="text" id="state" name="state" value="{{ old('state', $entity->state ?? 'Kerala') }}"
               class="form-control @error('state') is-invalid @enderror">
        @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" @selected(old('status', $entity->status) === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $entity->status) === 'inactive')>Inactive</option>
            <option value="blacklisted" @selected(old('status', $entity->status) === 'blacklisted')>Blacklisted</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea id="address" name="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $entity->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $entity->notes) }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-dark">{{ $submitLabel ?? 'Save' }}</button>
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel</a>
</div>
