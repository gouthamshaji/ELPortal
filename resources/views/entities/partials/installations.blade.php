@if (auth()->user()->can('create customers') && Route::has('installations.create'))
    <div class="mb-3">
        @if ($entity->branches->isEmpty())
            <p class="text-muted small mb-0">Add a branch first to record an installation.</p>
        @else
            <div class="dropdown">
                <button class="btn btn-sm btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-plus-lg"></i> Add Installation
                </button>
                <ul class="dropdown-menu">
                    @foreach ($entity->branches as $branch)
                        <li>
                            <a class="dropdown-item" href="{{ route('installations.create', $branch) }}">
                                {{ $branch->branch_name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif

<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Product</th>
                <th>Branch</th>
                <th>Install Date</th>
                <th>Sale Price</th>
                <th>AMC Expiry</th>
                <th>AMC Status</th>
                <th>Pending</th>
                <th class="text-end"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($entity->installations as $installation)
                @php $amc = $installation->amc_status; @endphp
                <tr>
                    <td class="fw-semibold">{{ $installation->product->name ?? '—' }}</td>
                    <td>{{ $installation->branch->branch_name ?? '—' }}</td>
                    <td>{{ optional($installation->install_date)->format('d M Y') ?: '—' }}</td>
                    <td>₹{{ number_format((float) $installation->sale_price, 2) }}</td>
                    <td>{{ optional($installation->amc_expiry_date)->format('d M Y') ?: '—' }}</td>
                    <td>
                        <span class="badge {{ $amc['badge'] }}">{{ $amc['label'] }}</span>
                        @if (! is_null($amc['days']) && $amc['days'] >= 0)
                            <span class="text-muted small">{{ $amc['days'] }}d</span>
                        @elseif (! is_null($amc['days']))
                            <span class="text-muted small">{{ abs($amc['days']) }}d ago</span>
                        @endif
                    </td>
                    <td>
                        @if ($installation->pending_balance > 0)
                            <span class="text-danger small">₹{{ number_format($installation->pending_balance, 2) }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('installations.show', $installation) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-muted text-center py-3">No installations yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
