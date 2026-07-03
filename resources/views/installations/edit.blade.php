@extends('layouts.app')

@section('title', 'Edit Installation')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('entities.index') }}">Entities</a></li>
            <li class="breadcrumb-item"><a href="{{ route('entities.show', $branch->entity) }}">{{ $branch->entity->name }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('installations.show', $installation) }}">Installation #{{ $installation->id }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-1">Edit Installation</h1>
            <p class="text-muted">Branch: <strong>{{ $branch->branch_name }}</strong></p>
            <form method="POST" action="{{ route('installations.update', $installation) }}">
                @method('PUT')
                @include('installations._form', ['submitLabel' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection
