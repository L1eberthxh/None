
@extends('layouts.app')

@section('title', 'Защищённая ячейка')

@section('content')
<div class="flex min-h-[75vh] items-center justify-center px-6 py-16">

    <div class="w-full max-w-md text-center">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.03]">

            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 class="h-8 w-8 text-gray-400">

                <rect x="3" y="11" width="18" height="10" rx="2"/>
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>

        </div>

        <h1 class="mt-8 text-2xl font-semibold text-white">
            Ячейка защищена
        </h1>

        <p class="mt-3 text-sm text-gray-500">
            Для получения доступа введи пароль, предоставленный отправителем.
        </p>

        <form action="{{ route('cells.shared.password', $cell->share_token) }}"
              method="POST"
              class="mt-8 text-left">

            @csrf

            <label for="password"
                   class="mb-2 block text-sm font-medium text-gray-300">
                Пароль доступа
            </label>

            <input
                type="password"
                name="password"
                id="password"
                required
                autofocus
                placeholder="Введи пароль"
                class="w-full rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-white/30"
            >

            @error('password')
                <p class="mt-2 text-sm text-red-400">
                    {{ $message }}
                </p>
            @enderror

            <button
                type="submit"
                class="mt-5 w-full rounded-xl bg-white px-5 py-3 text-sm font-medium text-black transition hover:bg-gray-200">
                Получить доступ
            </button>

        </form>

        <p class="mt-8 text-xs tracking-widest text-gray-600">
            NONE — SECURE DATA SHARING
        </p>

    </div>

</div>
@endsection
