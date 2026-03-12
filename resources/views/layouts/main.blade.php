<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Website')</title>
    <script src="https://cdn.tailwindcss.com"></script> </head>
<body class="bg-gray-100">

    <nav class="bg-blue-600 p-4 text-white">
        <div class="container mx-auto">
            <a href="{{ url('/') }}" class="font-bold mr-4">หน้าหลัก</a>
            <a href="{{ url('/about') }}">เกี่ยวกับเรา</a>
        </div>
    </nav>

    <main class="container mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
        @yield('content')
    </main>

    <footer class="text-center mt-10 text-gray-500">
        &copy; 2026 Project w02 - Laravel Blade
    </footer>

</body>
</html>