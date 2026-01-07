<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio App</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-white shadow p-4 flex justify-between items-center">
        <div>
            <a href="{{ route('home') }}" class="mr-4 font-bold text-lg hover:text-indigo-600 transition-colors">Home</a>
            <a href="{{ route('projects') }}" class="mr-4 font-bold text-lg hover:text-indigo-600 transition-colors">Projects</a>
            @auth
                <a href="{{ route('cms') }}" class="mr-4 font-bold text-lg hover:text-indigo-600 transition-colors">CMS</a>
            @endauth
        </div>
        <div>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="font-semibold text-lg text-red-600 hover:text-red-700 transition-colors">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="font-semibold text-lg text-indigo-600 hover:text-indigo-700 transition-colors">
                    Login
                </a>
            @endauth
        </div>
    </header>

    <main class="p-6">
        {{ $slot }}
    </main>

</body>
</html>
