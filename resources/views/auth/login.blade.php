@extends('layouts.auth')

@section('title', 'Вход — None')

@section('content')

    <div class="rounded-2xl border border-white/10 bg-[#101010] p-8 sm:p-10">

        <div class="mb-8">
            <h1 class="text-2xl font-semibold text-white">
                С возвращением
            </h1>

            <p class="mt-2 text-sm text-gray-400">
                Войди в своё защищённое пространство.
            </p>
        </div>

        <form action="login" method="POST">

            <div class="mb-5">
                @error('email')
                <p class="mb-2 text-red-500 text-sm">{{ $message }}</p>
                <label for="email" class="mb-2 block text-sm text-gray-300">
                    Юзернейм
                </label>
                @enderror

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Введите электронную почту"
                    autocomplete="email"
                    class="w-full rounded-lg border border-white/10 bg-white/[0.03]
                           px-4 py-4 text-base text-white outline-none
                           transition placeholder:text-gray-600
                           focus:border-white/40"
                >
            </div>

            <div class="mb-7">
                <label for="password" class="mb-2 block text-sm text-gray-300">
                    Пароль
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Введи пароль"
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-white/10 bg-white/[0.03]
                           px-4 py-4 text-base text-white outline-none
                           transition placeholder:text-gray-600
                           focus:border-white/40"
                >
            </div>

            <div class="flex justify-center">
                <button
                    type="submit"
                    class="w-full max-w-xs rounded-lg bg-white px-5 py-3
                           text-sm font-semibold text-black
                           transition hover:bg-gray-200 cursor-pointer">
                    Войти
                </button>
            </div>

        </form>

        <p class="mt-7 text-center text-sm text-gray-500">
            Ещё нет аккаунта?

            <a href="{{ route('register') }}"
               class="text-white transition hover:text-gray-300">
                Создать аккаунт
            </a>
        </p>

    </div>

@endsection