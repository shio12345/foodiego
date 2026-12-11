@extends('layouts.panel')

@section('title', 'Edit Category')
@section('heading', 'Edit Category')

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PATCH')
                @include('admin.categories._form', ['category' => $category])
            </form>
        </div>
    </div>
@endsection
