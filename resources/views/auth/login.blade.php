<x-layout>
    <x-page-header title="Login" description="Login page" />

    <div class="uk-width-large uk-margin-auto">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <x-form.field name="email" type="email" label="Email Address" required autocomplete="email" />

            <x-form.field name="password" type="password" label="Password" required autocomplete="current-password" />

            <div class="uk-margin-medium-top">
                <button type="submit" class="uk-button uk-button-primary uk-width-1-1" data-test="login-button">
                    Login
                </button>
            </div>
        </form>
    </div>
</x-layout>
