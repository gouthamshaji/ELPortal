@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
        <select id="product_id" name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
            <option value="">Select a product...</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}"
                    data-price="{{ $product->default_price }}"
                    @selected((string) old('product_id', $installation->product_id) === (string) $product->id)>
                    {{ $product->name }} (₹{{ number_format((float) $product->default_price, 2) }})
                </option>
            @endforeach
        </select>
        @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="active" @selected(old('status', $installation->status) === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $installation->status) === 'inactive')>Inactive</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="install_date" class="form-label">Install Date</label>
        <input type="date" id="install_date" name="install_date"
               value="{{ old('install_date', optional($installation->install_date)->format('Y-m-d')) }}"
               class="form-control @error('install_date') is-invalid @enderror">
        @error('install_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="sale_price" class="form-label">Sale Price (₹) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" id="sale_price" name="sale_price"
               value="{{ old('sale_price', $installation->sale_price ?? '0.00') }}"
               class="form-control @error('sale_price') is-invalid @enderror" required>
        @error('sale_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="amc_amount" class="form-label">AMC Amount (₹) <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" id="amc_amount" name="amc_amount"
               value="{{ old('amc_amount', $installation->amc_amount ?? '0.00') }}"
               class="form-control @error('amc_amount') is-invalid @enderror" required>
        @error('amc_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="amc_start_date" class="form-label">AMC Start Date</label>
        <input type="date" id="amc_start_date" name="amc_start_date"
               value="{{ old('amc_start_date', optional($installation->amc_start_date)->format('Y-m-d')) }}"
               class="form-control @error('amc_start_date') is-invalid @enderror">
        <div class="form-text">Leave the expiry blank to auto-set it to one year after the start date.</div>
        @error('amc_start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="amc_expiry_date" class="form-label">AMC Expiry Date</label>
        <input type="date" id="amc_expiry_date" name="amc_expiry_date"
               value="{{ old('amc_expiry_date', optional($installation->amc_expiry_date)->format('Y-m-d')) }}"
               class="form-control @error('amc_expiry_date') is-invalid @enderror">
        @error('amc_expiry_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="special_settings" class="form-label">Special Settings</label>
        <textarea id="special_settings" name="special_settings" rows="2"
                  class="form-control @error('special_settings') is-invalid @enderror"
                  placeholder="e.g. Medonic port COM3, backup path D:\">{{ old('special_settings', $installation->special_settings) }}</textarea>
        @error('special_settings') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="features_enabled" class="form-label">Features Enabled</label>
        <textarea id="features_enabled" name="features_enabled" rows="2"
                  class="form-control @error('features_enabled') is-invalid @enderror"
                  placeholder="e.g. Pharmacy, Barcode, CBC">{{ old('features_enabled', $installation->features_enabled) }}</textarea>
        @error('features_enabled') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="2"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $installation->notes) }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-dark">{{ $submitLabel ?? 'Save' }}</button>
    <a href="{{ route('entities.show', $branch->entity) }}" class="btn btn-outline-secondary">Cancel</a>
</div>
