@extends('layouts.panel')

@section('title', 'New Menu Item')
@section('heading', 'New Menu Item')

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.menu-items.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.menu-items._form')
            </form>
        </div>
    </div>
@endsection
