<x-layout>
    <div class="uk-width-large uk-margin-auto">
        <h1 class="uk-h2 uk-text-center uk-margin-remove-bottom">Register</h1>
        <p class="uk-text-center uk-text-muted uk-margin-small-top">Register page</p>

        <form method="POST" action="{{ route('register') }}" class="uk-margin-medium-top">
            @csrf

            <x-form.field name="name" label="Name" required autocomplete="name" autofocus />

            <x-form.field name="email" type="email" label="Email Address" required autocomplete="email" />

            <x-form.field name="password" type="password" label="Password" required autocomplete="new-password" />

            <x-form.field name="password_confirmation" id="password-confirm" type="password" label="Confirm Password" required autocomplete="new-password" />

            <div class="uk-margin-medium-top">
                <button type="submit" class="uk-button uk-button-primary uk-width-1-1" data-test="register-button">
                    Register
                </button>
            </div>
        </form>
    </div>
</x-layout>
