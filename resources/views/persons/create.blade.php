@extends('layouts.app')

@section('title', 'New Person')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('persons.index') }}">People</a></li>
            <li class="breadcrumb-item active">New</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">New Person</h1>
            <form method="POST" action="{{ route('persons.store') }}">
                @include('persons._form', ['submitLabel' => 'Create Person'])
            </form>
        </div>
    </div>
@endsection
