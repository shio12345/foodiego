@if (session('success'))
    <div class="alert alert--success" role="status" data-autodismiss>
        <p>{{ session('success') }}</p>
        <button class="alert__close" type="button" data-alert-close aria-label="Dismiss">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert--error" role="alert">
        <p>{{ session('error') }}</p>
        <button class="alert__close" type="button" data-alert-close aria-label="Dismiss">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert--error" role="alert">
        <div>
            <p><strong>Please fix the following:</strong></p>
            <ul class="alert__list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button class="alert__close" type="button" data-alert-close aria-label="Dismiss">&times;</button>
    </div>
@endif
