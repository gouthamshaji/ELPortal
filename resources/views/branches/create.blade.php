@extends('layouts.app')

@section('title', 'Add Branch')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item"><a href="{{ route('entities.show', $entity) }}">{{ $entity->name }}</a></li>
            <li class="breadcrumb-item active">Add Branch</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">Add Branch to {{ $entity->name }}</h1>
            <form method="POST" action="{{ route('branches.store', $entity) }}">
                @include('branches._form', ['submitLabel' => 'Add Branch'])
            </form>
        </div>
    </div>
@endsection
