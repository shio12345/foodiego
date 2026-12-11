@extends('layouts.panel')

@section('title', 'New Category')
@section('heading', 'New Category')

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                @include('admin.categories._form')
            </form>
        </div>
    </div>
@endsection
