<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourism Agency - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Vazirmatn, sans-serif; }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-md p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold">Tourism Agency</a>
            <div class="space-x-4 space-x-reverse">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-blue-600">پنل کاربری</a>
                @else
                    <a href="{{ url('/dashboard/login') }}" class="text-gray-600">ورود</a>
                    <a href="{{ url('/dashboard/register') }}" class="bg-blue-600 text-white px-4 py-2 rounded">ثبت نام</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-8 p-4">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white p-8 mt-16">
        <div class="container mx-auto text-center">
            <p>&copy; {{ date('Y') }} Tourism Agency. All rights reserved.</p>
        </div>
    </footer>
    @yield('scripts')
</body>
</html>
