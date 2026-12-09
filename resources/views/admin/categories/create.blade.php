@extends('layouts.panel')

@section('title', 'New Category')
@section('heading', 'New Category')

@section('content')
    <div class="max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form')
        </form>
    </div>
@endsection
