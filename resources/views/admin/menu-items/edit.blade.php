@extends('layouts.panel')

@section('title', 'Edit Menu Item')
@section('heading', 'Edit Menu Item')

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.menu-items.update', $menuItem) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                @include('admin.menu-items._form', ['menuItem' => $menuItem])
            </form>
        </div>
    </div>
@endsection
