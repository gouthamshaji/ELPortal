@extends('layouts.app')

@section('title', 'AMC Tracker')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1 class="h3 mb-0">AMC Tracker</h1>
    </div>

    <ul class="nav nav-pills mb-3 gap-1">
        @foreach ([
            'all'    => 'All',
            'expired'=> 'Expired',
            'exp30'  => 'Expiring in 30 days',
            'exp60'  => 'Expiring in 60 days',
        ] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $filter === $key ? 'active' : '' }}"
                   href="{{ route('amc.tracker', ['filter' => $key]) }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Entity</th>
                        <th>Branch</th>
                        <th>Product</th>
                        <th>AMC Expiry</th>
                        <th>Status</th>
                        <th>AMC Amount</th>
                        <th>Pending</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($installations as $installation)
                        @php $amc = $installation->amc_status; @endphp
                        <tr>
                            <td>
                                @if ($installation->branch?->entity)
                                    <a href="{{ route('entities.show', $installation->branch->entity) }}" class="text-decoration-none fw-semibold">
                                        {{ $installation->branch->entity->name }}
                                    </a>
                                    @if ($installation->branch->entity->district)
                                        <div class="text-muted small">{{ $installation->branch->entity->district }}</div>
                                    @endif
                                @else — @endif
                            </td>
                            <td>{{ $installation->branch->branch_name ?? '—' }}</td>
                            <td>{{ $installation->product->name ?? '—' }}</td>
                            <td>{{ optional($installation->amc_expiry_date)->format('d M Y') ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $amc['badge'] }}">{{ $amc['label'] }}</span>
                                @if (! is_null($amc['days']))
                                    <span class="text-muted small d-block">
                                        @if ($amc['days'] < 0)
                                            {{ abs($amc['days']) }}d overdue
                                        @else
                                            {{ $amc['days'] }}d left
                                        @endif
                                    </span>
                                @endif
                            </td>
                            <td>₹{{ number_format((float) $installation->amc_amount, 2) }}</td>
                            <td>
                                @if ($installation->pending_balance > 0)
                                    <span class="text-danger">₹{{ number_format($installation->pending_balance, 2) }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('installations.show', $installation) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @can('edit customers')
                                    <a href="{{ route('installations.show', $installation) }}#renewal_date" class="btn btn-sm btn-dark">Renew</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No installations match this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $installations->links() }}
    </div>
@endsection
