@php($user = $user ?? null)

<div class="space-y-5">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700">Full name</label>
            <input id="name" type="text" name="name" required maxlength="150"
                   value="{{ old('name', $user->name ?? '') }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700">Email address</label>
            <input id="email" type="email" name="email" required maxlength="150"
                   value="{{ old('email', $user->email ?? '') }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700">
                Password {{ $user ? '(leave blank to keep current)' : '' }}
            </label>
            <input id="password" type="password" name="password" minlength="8" @required(! $user)
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
        <div>
            <label for="role" class="block text-sm font-semibold text-gray-700">Role</label>
            <select id="role" name="role" required
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                @foreach ($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role ?? 'customer') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="phone" class="block text-sm font-semibold text-gray-700">Phone</label>
            <input id="phone" type="text" name="phone" maxlength="30"
                   value="{{ old('phone', $user->phone ?? '') }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
        <div>
            <label for="address" class="block text-sm font-semibold text-gray-700">Address</label>
            <input id="address" type="text" name="address" maxlength="500"
                   value="{{ old('address', $user->address ?? '') }}"
                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $user->is_active ?? true))
               class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
        Account is active
    </label>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">Save User</button>
    <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
</div>
