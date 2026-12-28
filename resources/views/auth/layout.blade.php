<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600&family=Barlow:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
</head>

<body class="@yield('body-class')">
    <div class="signin">
        <section class="showroom">
            <h2 class="showroom-title">@yield('showroom-title')</h2>
            <p class="showroom-text">@yield('showroom-text')</p>
            <div class="showroom-stage">
                <svg class="showroom-hex" viewBox="0 0 200 220" aria-hidden="true">
                    <path d="M100 8 192 59v102l-92 51-92-51V59z" />
                </svg>
                <img class="showroom-photo" src="@yield('showroom-photo')" width="1600" height="900" alt="">
            </div>
        </section>

        <main class="panel">
            <div class="panel-body">
                <img class="panel-logo" src="{{ asset('assets/img/logo.png') }}" width="500" height="500"
                    alt="Chirag Automotive">
                <h1 class="panel-title">@yield('heading')</h1>
                <p class="panel-intro">@yield('intro')</p>

                @if (session('error'))
                    <div class="alert" role="alert">{{ session('error') }}</div>
                @endif

                @yield('form')
            </div>

            <p class="panel-foot">
                Developed by <a href="https://www.thecurlybrackets.in/" target="_blank" rel="noopener">Curly Brackets</a>
            </p>
        </main>
    </div>

    <script>
        const password = document.getElementById('password');
        const reveal = document.getElementById('reveal');
        const form = document.getElementById('login-form');
        const submit = form.querySelector('.submit');

        reveal.addEventListener('click', () => {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            reveal.textContent = show ? 'Hide' : 'Show';
            reveal.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });

        form.addEventListener('submit', () => {
            password.type = 'password';
            submit.disabled = true;
            submit.textContent = 'Signing in…';
        });

        // Restore the button when the page comes back from the browser's back cache
        window.addEventListener('pageshow', () => {
            submit.disabled = false;
            submit.textContent = 'Sign in';
        });
    </script>
</body>

</html>
