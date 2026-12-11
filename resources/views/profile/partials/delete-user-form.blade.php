@if ($user->isStaff())
    <section>
        <h2 class="card-title">Delete Account</h2>
        <p class="meta mt-sm">Staff accounts cannot be deleted from the profile page. Contact an administrator if you need to deactivate this account.</p>
    </section>
@else
    <section>
        <h2 class="card-title">Delete Account</h2>
        <p class="meta mt-sm">Accounts with order history cannot be deleted. If your account is eligible, deleting it permanently removes your data.</p>

        @if ($errors->userDeletion->any())
            <div class="alert alert--error mt-sm" role="alert">
                <ul class="alert__list">
                    @foreach ($errors->userDeletion->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="danger-zone">
            <h3 class="danger-zone__title">Danger zone</h3>
            <p class="danger-zone__text">Enter your password to confirm permanent deletion of your account.</p>

            <form method="post" action="{{ route('profile.destroy') }}" data-confirm="Delete your account permanently? This cannot be undone.">
                @csrf
                @method('delete')

                <div class="form-group">
                    <label class="form-label" for="delete_password">Password</label>
                    <input class="form-input" id="delete_password" name="password" type="password" placeholder="Your current password">
                </div>

                <button class="btn btn--danger" type="submit">Delete Account</button>
            </form>
        </div>
    </section>
@endif
