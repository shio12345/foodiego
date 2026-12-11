@extends('layouts.panel')

@section('title', 'New User')
@section('heading', 'New User Account')

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                @include('admin.users._form')
            </form>
        </div>
    </div>
@endsection
