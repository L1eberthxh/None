<header class="w-full border-b border-white/10">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-8 py-5">

    {{-- Логотип --}}
    <a href="/" class="text-3xl font-semibold tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-white via-gray-300 to-gray-500">
        NONE
    </a>

    {{-- Навигация --}}
    <div class="flex items-center gap-8">
        @guest
        {{-- Навигация для гостей --}}

        <a href="#features" 
        class="text-sm text-gray-400 transition hover:text-white">
            Возможности
        </a>

        <a href="#security" 
        class="text-sm text-gray-400 transition hover:text-white">
            Безопасность
        </a>

        <a href="{{ route('about') }}"
    class="text-sm text-gray-400 transition hover:text-white">
    О проекте
        </a>
    
    {{-- Кнопки войти --}}
        <a href="{{ route('login') }}" 
        class="text-sm text-gray-300 transition hover:text-white">
            Войти
        </a>

        <a href="{{ route('register') }}" 
        class="rounded-lg border border-white/20 px-5 py-2.5 text-sm text-white transition hover:border-white/50 hover:bg-white/5">
            Регистрация
        </a>
        @endguest

        @auth
        <a href="{{ route('about') }}"
    class="text-sm text-gray-400 transition hover:text-white">
    О проекте
</a>


        <a href="{{ route('profile') }}" class="text-sm text-gray-400 transition hover:text-white">
            Мои ячейки
        </a>
        <details class="relative">

    <summary class="flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white transition hover:bg-white/10 cursor-pointer list-none">

        <span>{{ auth()->user()->username }}</span>
        <span class="text-gray-500">⌄</span>

    </summary>

    <div class="absolute right-0 top-full z-50 mt-3 w-56 rounded-xl border border-white/10 bg-[#151515] p-2 shadow-2xl">

        <div class="border-b border-white/10 px-3 py-3">
            <p class="text-sm font-medium text-white">
                {{ auth()->user()->username }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                {{ auth()->user()->email }}
            </p>
        </div>

        <a href="{{ route('profile') }}" class="block rounded-lg px-3 py-2.5 text-sm text-gray-300 transition hover:bg-white/5 hover:text-white">
            Профиль
        </a>

        <a href="{{ route('settings')  }}" class="block rounded-lg px-3 py-2.5 text-sm text-gray-300 transition hover:bg-white/5 hover:text-white">
            Настройки
        </a>

        <div class="my-1 border-t border-white/10"></div>

        <form method="post" action="{{ route('logout') }}"
        @csrf
        <button class="block rounded-lg px-3 py-2.5 text-sm text-red-400 transition hover:bg-white/5">
            Выйти
        </button>
        </form>

    </div>

</details>
        @endauth
    </div>
    </nav>
</header>

