@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">Edit Product</h1>
            <form method="POST" action="{{ route('products.update', $product) }}">
                @method('PUT')
                @include('products._form', ['submitLabel' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection
