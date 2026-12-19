<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield ('title', 'None - Авторизация')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#080808] text-white antialiased">

<main class="relative flex min-h-screen items-center justify-center 
             overflow-hidden px-6 py-12">


             <div class="pointer-events-none absolute inset-0
                         bg-[radial-gradient(ellipse_at_50%_0%, rgba(255, 255, 255, 255, 0.07), transparent_60%)]">
            </div>      

            <div class="relative w-full max-w-lg">

            <a href="/" class="mb-12 block text-center text-3xl font-semibold
            tracking-[3.2px] text-transparent bg-gradient-to-r from-white to-gray-500
            bg-clip-text">
            NONE
        </a>

@yield('content')

        <div class="mt-8 text-center">
            <a href="/" class="text-sm text-gray-500 transition hover:text-white">
                ← Вернуться на главную
            </a>
        </div>


</div>
</main>    
</body>
</html>