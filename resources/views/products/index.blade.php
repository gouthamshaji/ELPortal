@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Products</h1>
        @can('create customers')
            <a href="{{ route('products.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg"></i> New Product
            </a>
        @endcan
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search product name...">
        </div>
        <div class="col-6 col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="discontinued" @selected($status === 'discontinued')>Discontinued</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-dark">Search</button>
            @if ($q !== '' || $status)
                <a href="{{ route('products.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Default Price</th>
                        <th>AMC</th>
                        <th>Installations</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <span class="fw-semibold">{{ $product->name }}</span>
                                @if ($product->description)
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</div>
                                @endif
                            </td>
                            <td>₹{{ number_format((float) $product->default_price, 2) }}</td>
                            <td>
                                @if ($product->amc_eligible)
                                    <span class="badge bg-info text-dark">Eligible</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $product->installations_count }}</td>
                            <td>
                                <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @can('edit customers')
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('products.toggle', $product) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $product->status === 'active' ? 'warning' : 'success' }}">
                                            {{ $product->status === 'active' ? 'Discontinue' : 'Reactivate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">—</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>
@endsection
