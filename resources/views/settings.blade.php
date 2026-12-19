
@extends('layouts.app')

@section('title', 'Настройки — None')

@section('content')

<x-navbar />

<div class="mx-auto max-w-5xl px-8 py-12">

    <div class="mb-10">
        <p class="text-sm uppercase tracking-widest text-gray-500">
            Аккаунт
        </p>

        <h1 class="mt-3 text-4xl font-semibold tracking-tight">
            Настройки
        </h1>

        <p class="mt-3 text-gray-400">
            Управляй параметрами своего аккаунта и безопасностью.
        </p>
    </div>

    <!-- Данные аккаунта -->
    <div class="rounded-2xl border border-white/10 bg-white/[0.02] p-8">

        <div>
            <h2 class="text-lg font-semibold">Данные аккаунта</h2>
            <p class="mt-1 text-sm text-gray-500">
                Основная информация твоего профиля.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">

            <div>
                <label class="text-sm text-gray-400">Имя пользователя</label>
                <input type="text"
                    value="{{ auth()->user()->username }}"
                    disabled
                    class="mt-2 w-full rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-gray-400">
            </div>

            <div>
                <label class="text-sm text-gray-400">Электронная почта</label>
                <input type="email"
                    value="{{ auth()->user()->email }}"
                    disabled
                    class="mt-2 w-full rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-gray-400">
            </div>

        </div>

        <p class="mt-5 text-xs text-gray-600">
            Изменение данных аккаунта будет доступно в следующих версиях.
        </p>

    </div>

    <!-- Безопасность -->
    <div class="mt-6 rounded-2xl border border-white/10 bg-white/[0.02] p-8">

        <h2 class="text-lg font-semibold">Безопасность</h2>
        <p class="mt-1 text-sm text-gray-500">
            Защита доступа к твоему аккаунту.
        </p>

        <div class="mt-6 flex items-center justify-between gap-4 rounded-xl border border-white/10 bg-white/[0.02] p-5">

            <div>
                <p class="text-sm font-medium">Пароль аккаунта</p>
                <p class="mt-1 text-xs text-gray-500">
                    Регулярно обновляй пароль для защиты аккаунта.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                ••••••••
            </span>

        </div>

    </div>

    <!-- Удаление аккаунта -->
    <div class="mt-6 rounded-2xl border border-red-500/20 bg-red-500/[0.02] p-8">

        <h2 class="text-lg font-semibold text-red-400">
            Удаление аккаунта
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Удаление аккаунта приведёт к потере доступа к твоим ячейкам и данным.
        </p>

        <button type="button"
            class="mt-6 rounded-lg border border-red-500/30 px-5 py-2.5 text-sm text-red-400 transition hover:bg-red-500/10 cursor-pointer">
            Удалить аккаунт
        </button>

    </div>

</div>

@endsection
