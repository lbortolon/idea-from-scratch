<nav class="uk-navbar-container">
    <div class="uk-container">
        <div uk-navbar>
            <div class="uk-navbar-left">
                <a class="uk-navbar-item uk-logo" href="/">
                    <img src="{{ asset('images/logo.svg') }}" alt="" width="32" height="32" class="uk-margin-small-right">
                    {{ config('app.name') }}
                </a>
            </div>
            <div class="uk-navbar-right">
                <ul class="uk-navbar-nav">
                    @auth
                        <li>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.nextElementSibling.submit();">Logout</a>
                            <form method="POST" action="{{ route('logout') }}" hidden>
                                @csrf
                            </form>
                        </li>
                    @endauth
                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>
</nav>
