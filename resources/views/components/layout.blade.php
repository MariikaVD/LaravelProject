<!DOCTYPE html>
<html lang="uk" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'My Laravel Site' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-base-100 text-base-content flex flex-col">

    <header class="navbar bg-base-200 shadow-md px-6">
        <div class="navbar-start">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-primary">
                My Laravel Site
            </a>
        </div>

        <div class="navbar-end gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="btn btn-ghost">Головна</a>
            <a href="{{ route('notes.index') }}" class="btn btn-ghost">Нотатки</a>

            @auth
                <span class="font-semibold px-2">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-error btn-outline">
                        Вийти
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Увійти</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Реєстрація</a>
            @endauth
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto p-6">
        {{ $slot }}
    </main>

    <footer class="footer footer-center bg-base-200 text-base-content p-5">
        <p>My Laravel Site © 2026</p>
    </footer>

</body>
</html>
