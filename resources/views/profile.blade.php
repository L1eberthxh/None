@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<x-navbar />
<div class="mx-auto max-w-7xl px-8 py-12">
    <h1 class="text-sm text-gray-500 uppercase tracking-widest">Личный кабинет</h1>
    <p class="mt-3 text-4xl font-semibold tracking-tight">
        Привет, {{auth()->user()->username}}
    </p>
    <p class="mt-3 text-gray-400 text-base">Управляй своими ячейками и контролируй доступ к данным</p>


<div class="mt-10 grid grid-cols-1 gap-4 md:grid-cols-3">

    <div class="rounded-xl border border-white/10 bg-white/[0.03] p-6">
        <p class="text-sm text-gray-400">Всего ячеек</p>
        <p class="mt-3 text-3xl font-semibold">{{ $cells->count() }}</p>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/[0.03] p-6">
        <p class="text-sm text-gray-400">Активные</p>
        <p class="mt-3 text-3xl font-semibold">{{ $activeCells->count() }}</p>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/[0.03] p-6">
        <p class="text-sm text-gray-400">Истекшие</p>
        <p class="mt-3 text-3xl font-semibold">{{ $expiredCells }}</p>
    </div>
</div>

<div class="mt-12">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold">Мои ячейки</h2>
            <p class="mt-1 text-sm text-gray-500">Управляй своими файлами и данными</p>
        </div>

        <a href="create" class="rounded-lg bg-white px-5 py-2.5 text-sm font-medium text-black transition hover:bg-gray-200">
            + Создать ячейку
        </a>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/[0.02] px-6 py-16 text-center">

<svg
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 64 64"
    fill="none"
    stroke="currentColor"
    stroke-width="1.6"
    stroke-linecap="round"
    stroke-linejoin="round"
    class="mx-auto mb-5 h-12 w-12 text-gray-500"
>
    <rect x="10" y="9" width="44" height="46" rx="7"/>
    <path d="M17 16h30v32H17z" opacity="0.5"/>
    <circle cx="32" cy="31" r="8"/>
    <path d="M32 27v8m-3-4h6"/>
    <path d="M24 55v3m16-3v3"/>
</svg>

        
@if ($cells->isEmpty())

    <div class="rounded-xl border border-white/10 bg-white/[0.02] px-6 py-16 text-center">
        <h3 class="text-lg font-medium">Пока здесь пусто</h3>

        <p class="mt-2 text-sm text-gray-500">
            Создай первую ячейку, чтобы начать хранить и передавать данные.
        </p>

        <a href="{{ route('create') }}"
           class="mt-6 inline-block rounded-lg border border-white/20 px-5 py-2.5 text-sm text-white transition hover:bg-white/5">
            Создать первую ячейку
        </a>
    </div>

@else

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

        @foreach ($cells as $cell)

            <a href="{{ route('cells.show', $cell->id) }}"
                    class="block rounded-xl border border-white/10 bg-white/[0.03] p-6 transition hover:border-white/30 hover:bg-white/[0.05]">

                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-lg font-medium">
                        {{ $cell->title }}
                    </h3>

                    <span class="rounded-md border border-white/10 px-2 py-1 text-xs text-gray-400">
                        {{ match($cell->type) {
                            'file' => 'Файл',
                            'text' => 'Текст',
                            'secret' => 'Секрет',
                        } }}
                    </span>
                </div>

                @if ($cell->description)
                    <p class="mt-3 text-sm text-gray-400">
                        {{ $cell->description }}
                    </p>
                @endif

                <div class="mt-6 space-y-2 text-sm text-gray-500">
                    <p>
                        Создана: {{ $cell->created_at->format('d.m.Y H:i') }}
                    </p>

                    <p>
                        Открытий: {{ $cell->opens_count }}
                        / {{ $cell->max_opens ?? '∞' }}
                    </p>

                    <p>
                        Истекает:
                        {{ $cell->expires_at
                            ? $cell->expires_at->format('d.m.Y H:i')
                            : 'Без ограничений' }}
                    </p>
                </div>

                <div class="mt-5 border-t border-white/10 pt-4">

                    @if (
                        ($cell->expires_at && $cell->expires_at->isPast())
                        || ($cell->max_opens !== null && $cell->opens_count >= $cell->max_opens)
                    )
                        <span class="text-sm text-red-400">Ячейка недоступна</span>
                    @else
                        <span class="text-sm text-green-400">Активна</span>
                    @endif

                </div>

</a>

        @endforeach

    </div>

@endif

    </div> 

</div>
</div>
    

@endsection