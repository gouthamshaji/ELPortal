@extends('layouts.app')

@section('title', 'Installation #'.$installation->id)

@php $amc = $installation->amc_status; @endphp

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item"><a href="{{ route('entities.show', $installation->branch->entity) }}">{{ $installation->branch->entity->name }}</a></li>
            <li class="breadcrumb-item active">Installation #{{ $installation->id }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h1 class="h3 mb-1">
                        {{ $installation->product->name ?? 'Product' }}
                        <span class="badge {{ $installation->status === 'active' ? 'bg-success' : 'bg-secondary' }} align-middle">
                            {{ ucfirst($installation->status) }}
                        </span>
                    </h1>
                    <div class="text-muted">
                        <span class="me-3"><i class="bi bi-building"></i> {{ $installation->branch->branch_name }}</span>
                        @if ($installation->install_date)
                            <span class="me-3"><i class="bi bi-calendar-event"></i> Installed {{ $installation->install_date->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                @can('edit customers')
                    <div class="d-flex gap-2">
                        <a href="{{ route('installations.edit', $installation) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('installations.toggle', $installation) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline-{{ $installation->status === 'active' ? 'warning' : 'success' }} btn-sm">
                                {{ $installation->status === 'active' ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Installation Details</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted">Sale Price</dt>
                        <dd class="col-7">₹{{ number_format((float) $installation->sale_price, 2) }}</dd>

                        <dt class="col-5 text-muted">AMC Amount</dt>
                        <dd class="col-7">₹{{ number_format((float) $installation->amc_amount, 2) }}</dd>

                        <dt class="col-5 text-muted">Special Settings</dt>
                        <dd class="col-7">{{ $installation->special_settings ?: '—' }}</dd>

                        <dt class="col-5 text-muted">Features Enabled</dt>
                        <dd class="col-7">{{ $installation->features_enabled ?: '—' }}</dd>

                        <dt class="col-5 text-muted">Installed By</dt>
                        <dd class="col-7">{{ $installation->installer->name ?? '—' }}</dd>

                        @if ($installation->notes)
                            <dt class="col-5 text-muted">Notes</dt>
                            <dd class="col-7">{{ $installation->notes }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">AMC Status</div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge {{ $amc['badge'] }} fs-6">{{ $amc['label'] }}</span>
                        @if (! is_null($amc['days']))
                            <span class="text-muted small">
                                @if ($amc['days'] < 0)
                                    {{ abs($amc['days']) }} days overdue
                                @else
                                    {{ $amc['days'] }} days remaining
                                @endif
                            </span>
                        @endif
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted">AMC Start</dt>
                        <dd class="col-7">{{ optional($installation->amc_start_date)->format('d M Y') ?: '—' }}</dd>

                        <dt class="col-5 text-muted">AMC Expiry</dt>
                        <dd class="col-7">{{ optional($installation->amc_expiry_date)->format('d M Y') ?: '—' }}</dd>

                        <dt class="col-5 text-muted">Pending Balance</dt>
                        <dd class="col-7">
                            @if ($installation->pending_balance > 0)
                                <span class="text-danger fw-semibold">₹{{ number_format($installation->pending_balance, 2) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    @can('edit customers')
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white fw-semibold">Record AMC Renewal</div>
            <div class="card-body">
                <form method="POST" action="{{ route('amc-renewals.store', $installation) }}" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label for="renewal_date" class="form-label">Renewal Date <span class="text-danger">*</span></label>
                        <input type="date" id="renewal_date" name="renewal_date" value="{{ old('renewal_date', now()->format('Y-m-d')) }}"
                               class="form-control @error('renewal_date') is-invalid @enderror" required>
                        @error('renewal_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="amount_charged" class="form-label">Amount Charged (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" id="amount_charged" name="amount_charged"
                               value="{{ old('amount_charged', $installation->amc_amount) }}"
                               class="form-control @error('amount_charged') is-invalid @enderror" required>
                        @error('amount_charged') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="amount_paid" class="form-label">Amount Paid (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" id="amount_paid" name="amount_paid"
                               value="{{ old('amount_paid', $installation->amc_amount) }}"
                               class="form-control @error('amount_paid') is-invalid @enderror" required>
                        @error('amount_paid') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="payment_mode" class="form-label">Payment Mode</label>
                        <select id="payment_mode" name="payment_mode" class="form-select @error('payment_mode') is-invalid @enderror">
                            @foreach (['Cash', 'UPI', 'Bank Transfer', 'Cheque'] as $mode)
                                <option value="{{ $mode }}" @selected(old('payment_mode') === $mode)>{{ $mode }}</option>
                            @endforeach
                        </select>
                        @error('payment_mode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="valid_from" class="form-label">Valid From</label>
                        <input type="date" id="valid_from" name="valid_from"
                               value="{{ old('valid_from', optional($installation->amc_expiry_date)->format('Y-m-d')) }}"
                               class="form-control @error('valid_from') is-invalid @enderror">
                        <div class="form-text">Defaults to current expiry if blank.</div>
                        @error('valid_from') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="valid_until" class="form-label">Valid Until</label>
                        <input type="date" id="valid_until" name="valid_until" value="{{ old('valid_until') }}"
                               class="form-control @error('valid_until') is-invalid @enderror">
                        <div class="form-text">Defaults to valid from + 1 year if blank.</div>
                        @error('valid_until') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="receipt_number" class="form-label">Receipt Number</label>
                        <input type="text" id="receipt_number" name="receipt_number" value="{{ old('receipt_number') }}"
                               class="form-control @error('receipt_number') is-invalid @enderror">
                        @error('receipt_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="notes" class="form-label">Notes</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}"
                               class="form-control @error('notes') is-invalid @enderror">
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-dark btn-sm">
                            <i class="bi bi-check-lg"></i> Record Renewal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white fw-semibold">AMC Renewal History</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Charged</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Valid Period</th>
                        <th>Mode</th>
                        <th>Receipt</th>
                        <th>Collected By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($installation->renewals as $renewal)
                        <tr>
                            <td>{{ $renewal->renewal_date->format('d M Y') }}</td>
                            <td>₹{{ number_format((float) $renewal->amount_charged, 2) }}</td>
                            <td>₹{{ number_format((float) $renewal->amount_paid, 2) }}</td>
                            <td>
                                @if ((float) $renewal->balance > 0)
                                    <span class="text-danger">₹{{ number_format((float) $renewal->balance, 2) }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $renewal->valid_from->format('d M Y') }} – {{ $renewal->valid_until->format('d M Y') }}</td>
                            <td>{{ $renewal->payment_mode }}</td>
                            <td>{{ $renewal->receipt_number ?: '—' }}</td>
                            <td>{{ $renewal->collector->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-muted text-center py-3">No renewals recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
