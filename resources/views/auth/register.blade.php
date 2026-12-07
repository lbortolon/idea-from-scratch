<x-layout>
    <div class="uk-card uk-card-default uk-card-body">
        <h1 class="uk-card-title uk-text-center">Register</h1>
        <p class="uk-text-center uk-text-meta">Register page</p>   
        
        <div class="uk-margin uk-width-large uk-margin-auto">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <x-form.field name="name" label="Name" required autocomplete="name" autofocus />

                <x-form.field name="email" type="email" label="Email Address" required autocomplete="email" />

                <x-form.field name="password" type="password" label="Password" required autocomplete="new-password" />

                <x-form.field name="password_confirmation" id="password-confirm" type="password" label="Confirm Password" required autocomplete="new-password" />

                <div class="uk-margin">
                    <button type="submit" class="uk-button uk-button-primary">
                        Register
                    </button>
                </div>
            </form> 
        </div>
    </div>
</x-layout>