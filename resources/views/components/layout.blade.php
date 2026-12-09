@props([
    'title' => config('app.name')
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="uk-section-secondary uk-height-viewport">
        <x-nav />

        <main class="uk-container uk-section">
            {{ $slot }}
        </main>

        @session('success')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    UIkit.notification({
                        message: @js(e($value)),
                        status: 'success',
                        pos: 'bottom-right',
                        timeout: 3000,
                    });
                });
            </script>
        @endsession
    </body>
</html>
