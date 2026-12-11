@extends('layouts.panel')

@section('title', 'Users')
@section('heading', 'User Accounts')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">User Accounts</h1>
            <p class="page-subtitle">Manage customers and staff access.</p>
        </div>
        <a class="btn" href="{{ route('admin.users.create') }}">New User</a>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.users.index') }}">
        <div class="filter-field filter-field--grow">
            <label class="filter-label" for="q">Search</label>
            <input class="form-input" id="q" type="text" name="q" value="{{ $search }}" placeholder="Search name or email">
        </div>
        <div class="filter-field">
            <label class="filter-label" for="role">Role</label>
            <select class="form-select" id="role" name="role">
                <option value="">All roles</option>
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption }}" @selected($role === $roleOption)>{{ ucfirst($roleOption) }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn btn--sm" type="submit">Filter</button>
            @if ($search !== '' || $role)
                <a class="btn btn--secondary btn--sm" href="{{ route('admin.users.index') }}">Reset</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th class="numeric">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $account)
                        <tr>
                            <td>
                                <div class="table-user">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($account->name, 0, 1)) }}</span>
                                    <div>
                                        <p class="table-user__name">{{ $account->name }}</p>
                                        <p class="table-user__email">{{ $account->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge--muted">{{ $account->role }}</span></td>
                            <td>{{ $account->phone ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $account->is_active ? 'badge--delivered' : 'badge--cancelled' }}">
                                    {{ $account->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn--secondary btn--sm" href="{{ route('admin.users.edit', $account) }}">Edit</a>
                                    @if ($account->id !== auth()->id() && ! $account->isAdmin())
                                        <form method="POST" action="{{ route('admin.users.destroy', $account) }}" data-confirm="Delete this user?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--danger btn--sm" type="submit">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="meta">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}
@endsection
