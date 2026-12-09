@extends('layouts.panel')

@section('title', 'New Menu Item')
@section('heading', 'New Menu Item')

@section('content')
    <div class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.menu-items.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.menu-items._form')
        </form>
    </div>
@endsection
