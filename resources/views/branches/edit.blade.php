@extends('layouts.app')

@section('title', 'Edit Branch')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item"><a href="{{ route('entities.show', $entity) }}">{{ $entity->name }}</a></li>
            <li class="breadcrumb-item active">Edit Branch</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">Edit Branch</h1>
            <form method="POST" action="{{ route('branches.update', $branch) }}">
                @method('PUT')
                @include('branches._form', ['submitLabel' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection
