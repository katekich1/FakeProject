<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - FakeProject</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md text-center">
        <h1 class="text-2xl font-bold mb-4">Selamat datang, {{ Auth::user()->name ?? 'User' }} 👋</h1>
        <a href="{{ route('logout') }}" class="text-red-600 hover:underline">Logout</a>
    </div>
</body>
</html>
