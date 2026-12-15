<x-layout>
    <x-page-header title="Register" description="Register page" />

    <div class="uk-width-large uk-margin-auto">
        <form method="POST" action="{{ route('register') }}">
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
