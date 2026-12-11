@extends('layouts.panel')

@section('title', 'Edit User')
@section('heading', 'Edit User Account')

@section('content')
    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PATCH')
                @include('admin.users._form', ['user' => $user])
            </form>
        </div>
    </div>
@endsection
