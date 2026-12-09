@extends('layouts.panel')

@section('title', 'New User')
@section('heading', 'New User Account')

@section('content')
    <div class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form')
        </form>
    </div>
@endsection
