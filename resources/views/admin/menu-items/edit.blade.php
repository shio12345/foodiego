@extends('layouts.panel')

@section('title', 'Edit Menu Item')
@section('heading', 'Edit Menu Item')

@section('content')
    <div class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.menu-items.update', $menuItem) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.menu-items._form', ['menuItem' => $menuItem])
        </form>
    </div>
@endsection
