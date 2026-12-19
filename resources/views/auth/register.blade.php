@extends('layouts.auth')

@section('title', 'Регистрация — None')

@section('content')

    <div class="rounded-2xl border border-white/10 bg-[#101010] p-8 sm:p-10">

        <div class="mb-8">
            <h1 class="text-2xl font-semibold text-white">
                Создание аккаунта
            </h1>

            <p class="mt-2 text-sm text-gray-400">
                Создай своё защищённое пространство.
            </p>
        </div>

        <form action="{{ route('store') }}" method="POST">
            @csrf
            <div class="mb-5">
                @error('username')
                    <p class="mb-2 text-red-500 text-sm">{{ $message }}</p>
                @enderror
                <label for="username" class="mb-2 block text-sm text-gray-300">
                    Юзернейм
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Придумай юзернейм"
                    class="w-full rounded-lg border border-white/10 bg-white/[0.03]
                           px-4 py-3 text-sm text-white outline-none
                           transition placeholder:text-gray-600
                           focus:border-white/40">
            </div>

            <div class="mb-5">
                @error('email')
                    <p class="mb-2 text-red-500 text-sm">{{ $message }}</p>
                @enderror
                <label for="email" class="mb-2 block text-sm text-gray-300">
                    Электронная почта
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="name@example.com"
                    class="w-full rounded-lg border border-white/10 bg-white/[0.03]
                           px-4 py-3 text-sm text-white outline-none
                           transition placeholder:text-gray-600
                           focus:border-white/40">
            </div>

            <div class="mb-5">
                @error('password')
                    <p class="mb-2 text-red-500 text-sm">{{ $message }}</p>
                @enderror
                <label for="password" class="mb-2 block text-sm text-gray-300">
                    Пароль
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Минимум 8 символов"
                    class="w-full rounded-lg border border-white/10 bg-white/[0.03]
                           px-4 py-3 text-sm text-white outline-none
                           transition placeholder:text-gray-600
                           focus:border-white/40">
                
            </div>

            <div class="mb-7">@error('password')
                    <p class="mb-2 text-red-500 text-sm">{{ $message }}</p>
                @enderror

                <label for="password_confirmation"
                       class="mb-2 block text-sm text-gray-300">
                    Повторите пароль
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Повторите пароль"
                    class="w-full rounded-lg border border-white/10 bg-white/[0.03]
                           px-4 py-3 text-sm text-white outline-none
                           transition placeholder:text-gray-600
                           focus:border-white/40">
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-white px-5 py-3.5
                       text-sm font-semibold text-black
                       transition hover:bg-gray-200 cursor-pointer">
                Создать аккаунт
            </button>

        </form>

        <p class="mt-7 text-center text-sm text-gray-500">
            Уже есть аккаунт?

            <a href="{{ route('login') }}"
               class="text-white transition hover:text-gray-300">
                Войти
            </a>
        </p>

    </div>

@endsection