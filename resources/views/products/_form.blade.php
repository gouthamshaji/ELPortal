@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
               class="form-control @error('name') is-invalid @enderror" required autofocus>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="default_price" class="form-label">Default Price (₹) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" id="default_price" name="default_price"
               value="{{ old('default_price', $product->default_price ?? '0.00') }}"
               class="form-control @error('default_price') is-invalid @enderror" required>
        @error('default_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" @selected(old('status', $product->status) === 'active')>Active</option>
            <option value="discontinued" @selected(old('status', $product->status) === 'discontinued')>Discontinued</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="amc_eligible" name="amc_eligible" value="1"
                   @checked(old('amc_eligible', $product->amc_eligible))>
            <label class="form-check-label" for="amc_eligible">AMC eligible</label>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-dark">{{ $submitLabel ?? 'Save' }}</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
