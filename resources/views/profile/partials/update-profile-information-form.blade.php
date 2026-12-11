<section>
    <h2 class="card-title">Profile Information</h2>
    <p class="meta mt-sm">Update your account details, contact number, and default delivery address.</p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form class="mt-md" method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="name">Full name</label>
                <input class="form-input" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="phone">Mobile number</label>
                <input class="form-input" id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="09XX XXX XXXX" autocomplete="tel">
                @error('phone')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Default delivery address</label>
                <input class="form-input" id="address" name="address" type="text" value="{{ old('address', $user->address) }}" maxlength="500" placeholder="House number, street, barangay, city">
                @error('address')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="alert alert--warning">
                <div>
                    <p>Your email address is unverified.</p>
                    <p class="meta">Use the button below to resend the verification email.</p>
                </div>
                <button class="link-button" form="send-verification" type="submit">Resend email</button>
            </div>
        @endif

        <div class="btn-group mt-md">
            <button class="btn" type="submit">Save</button>
            @if (session('status') === 'profile-updated')
                <span class="meta">Saved.</span>
            @endif
        </div>
    </form>
</section>
