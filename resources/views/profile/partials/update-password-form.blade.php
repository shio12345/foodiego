<section>
    <h2 class="card-title">Update Password</h2>
    <p class="meta mt-sm">Use a long, unique password to keep your account secure.</p>

    <form class="mt-md" method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-group">
            <label class="form-label" for="update_password_current_password">Current password</label>
            <input class="form-input" id="update_password_current_password" name="current_password" type="password" autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="update_password_password">New password</label>
                <input class="form-input" id="update_password_password" name="password" type="password" autocomplete="new-password">
                @error('password', 'updatePassword')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="update_password_password_confirmation">Confirm password</label>
                <input class="form-input" id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                @error('password_confirmation', 'updatePassword')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="btn-group mt-md">
            <button class="btn" type="submit">Save</button>
            @if (session('status') === 'password-updated')
                <span class="meta">Saved.</span>
            @endif
        </div>
    </form>
</section>
