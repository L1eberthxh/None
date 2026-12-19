
@extends('layouts.app')

@section('title', 'Ячейка недоступна')

@section('content')
<div class="flex min-h-[75vh] items-center justify-center px-6 py-16">
    <div class="w-full max-w-lg text-center">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.03]">
            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 class="h-8 w-8 text-gray-400">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 9v4m0 4h.01M10.3 3.9 1.8 18.2A1.5 1.5 0 0 0 3.1 20.5h17.8a1.5 1.5 0 0 0 1.3-2.3L13.7 3.9a1.5 1.5 0 0 0-3.4 0Z"/>
            </svg>
        </div>

        <h1 class="mt-8 text-2xl font-semibold text-white">
            Ячейка больше недоступна
        </h1>

        <p class="mt-3 text-sm leading-6 text-gray-500">
            {{ $message ?? 'Ссылка больше не действительна или ячейка была удалена.' }}
        </p>

        <a href="{{ url('/') }}"
           class="mt-8 inline-block rounded-lg bg-white px-6 py-3 text-sm font-medium text-black transition hover:bg-gray-200">
            На главную
        </a>

        <p class="mt-8 text-xs tracking-widest text-gray-600">
            NONE — SECURE DATA SHARING
        </p>

    </div>
</div>
@endsection
