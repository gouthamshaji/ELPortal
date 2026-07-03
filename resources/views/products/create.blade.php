@extends('layouts.app')

@section('title', 'New Product')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active">New</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">New Product</h1>
            <form method="POST" action="{{ route('products.store') }}">
                @include('products._form', ['submitLabel' => 'Create Product'])
            </form>
        </div>
    </div>
@endsection
