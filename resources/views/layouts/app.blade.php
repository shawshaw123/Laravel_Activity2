<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-amber': '#FFBF00',
                        'brand-green': '#31472e',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-[#f8f9fa] min-h-screen text-[#31472e]">
    @if(session()->has('success'))
        <div class="fixed top-4 right-4 bg-brand-green text-brand-amber px-6 py-3 rounded-lg shadow-lg z-50 border border-brand-amber animate-pulse">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session()->has('error'))
        <div class="fixed top-4 right-4 bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-pulse">
            {{ session('error') }}
        </div>
    @endif

    <div class="container mx-auto px-4 py-8">
        @yield('content')
    </div>
</body>
</html>
