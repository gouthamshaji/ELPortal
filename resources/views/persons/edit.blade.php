@extends('layouts.app')

@section('title', 'Edit Person')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('persons.index') }}">People</a></li>
            <li class="breadcrumb-item"><a href="{{ route('persons.show', $person) }}">{{ $person->name }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">Edit Person</h1>
            <form method="POST" action="{{ route('persons.update', $person) }}">
                @method('PUT')
                @include('persons._form', ['submitLabel' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection
