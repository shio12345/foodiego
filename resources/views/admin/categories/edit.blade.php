@extends('layouts.panel')

@section('title', 'Edit Category')
@section('heading', 'Edit Category')

@section('content')
    <div class="max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PATCH')
            @include('admin.categories._form', ['category' => $category])
        </form>
    </div>
@endsection
