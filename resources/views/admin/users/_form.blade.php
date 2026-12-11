@php($user = $user ?? null)

<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="name">Full name</label>
        <input class="form-input" id="name" type="text" name="name" required maxlength="150" value="{{ old('name', $user->name ?? '') }}">
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="email">Email address</label>
        <input class="form-input" id="email" type="email" name="email" required maxlength="150" value="{{ old('email', $user->email ?? '') }}">
        @error('email')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="password">Password {{ $user ? '(leave blank to keep current)' : '' }}</label>
        <input class="form-input" id="password" type="password" name="password" minlength="8" @required(! $user)>
        @error('password')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="role">Role</label>
        @if ($user?->isAdmin())
            <input type="hidden" name="role" value="{{ $user->role }}">
            <select class="form-select" id="role" disabled>
                <option>{{ ucfirst($user->role) }} (protected)</option>
            </select>
            <p class="form-hint">Administrator roles cannot be changed.</p>
        @else
            <select class="form-select" id="role" name="role" required>
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption }}" @selected(old('role', $user->role ?? 'customer') === $roleOption)>{{ ucfirst($roleOption) }}</option>
                @endforeach
            </select>
            @error('role')
                <p class="form-error">{{ $message }}</p>
            @enderror
        @endif
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="phone">Phone</label>
        <input class="form-input" id="phone" type="text" name="phone" maxlength="30" value="{{ old('phone', $user->phone ?? '') }}">
        @error('phone')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="address">Address</label>
        <input class="form-input" id="address" type="text" name="address" maxlength="500" value="{{ old('address', $user->address ?? '') }}">
        @error('address')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<label class="form-check">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
    <span>Account is active</span>
</label>

<div class="btn-group mt-md">
    <button class="btn" type="submit">Save User</button>
    <a class="btn btn--secondary" href="{{ route('admin.users.index') }}">Cancel</a>
</div>
