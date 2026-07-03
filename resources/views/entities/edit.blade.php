@extends('layouts.app')

@section('title', 'Edit Entity')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item"><a href="{{ route('entities.show', $entity) }}">{{ $entity->name }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">Edit Entity</h1>
            <form method="POST" action="{{ route('entities.update', $entity) }}">
                @method('PUT')
                @include('entities._form', ['submitLabel' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection
