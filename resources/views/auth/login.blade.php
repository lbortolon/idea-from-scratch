<x-layout>
    <div class="uk-card uk-card-default uk-card-body">
        <h1 class="uk-card-title uk-text-center">Login</h1>
        <p class="uk-text-center uk-text-meta">Login page</p>   
        
        <div class="uk-margin uk-width-large uk-margin-auto">

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-form.field name="email" type="email" label="Email Address" required autocomplete="email" />

                <x-form.field name="password" type="password" label="Password" required autocomplete="current-password" />

                <div class="uk-margin">
                    <button type="submit" class="uk-button uk-button-primary">
                        Login
                    </button>
                </div>
            </form> 
        </div>
    </div>
</x-layout>