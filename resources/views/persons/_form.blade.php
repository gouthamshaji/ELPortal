@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $person->name) }}"
               class="form-control @error('name') is-invalid @enderror" required autofocus>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" @selected(old('status', $person->status) === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $person->status) === 'inactive')>Inactive</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="phone_1" class="form-label">Phone 1</label>
        <input type="text" id="phone_1" name="phone_1" value="{{ old('phone_1', $person->phone_1) }}"
               class="form-control @error('phone_1') is-invalid @enderror">
        @error('phone_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="phone_2" class="form-label">Phone 2</label>
        <input type="text" id="phone_2" name="phone_2" value="{{ old('phone_2', $person->phone_2) }}"
               class="form-control @error('phone_2') is-invalid @enderror">
        @error('phone_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="whatsapp" class="form-label">WhatsApp</label>
        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $person->whatsapp) }}"
               class="form-control @error('whatsapp') is-invalid @enderror">
        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $person->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $person->notes) }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-dark">{{ $submitLabel ?? 'Save' }}</button>
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel</a>
</div>
