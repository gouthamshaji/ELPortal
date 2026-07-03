@extends('layouts.app')

@section('title', 'New Entity')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item active">New</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">New Entity</h1>
            <form method="POST" action="{{ route('entities.store') }}">
                @include('entities._form', ['submitLabel' => 'Create Entity'])
            </form>
        </div>
    </div>
@endsection
