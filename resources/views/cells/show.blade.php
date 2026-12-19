
@extends('layouts.app')

@section('title', $cell->title)

@section('content')

<x-navbar />

<div class="mx-auto max-w-5xl px-8 py-12">

    <a href="{{ route('profile') }}"
       class="text-sm text-gray-500 transition hover:text-white">
        ← Назад к моим ячейкам
    </a>

    <div class="mt-8">

        <div class="flex flex-wrap items-center gap-3">

            <h1 class="text-3xl font-semibold tracking-tight">
                {{ $cell->title }}
            </h1>

            <span class="rounded-md border border-white/10 px-3 py-1 text-xs text-gray-400">
                {{ match($cell->type) {
                    'file' => 'Файл',
                    'text' => 'Текст',
                    'secret' => 'Секрет',
                } }}
            </span>

        </div>

        @if ($cell->description)
            <p class="mt-3 text-gray-400">
                {{ $cell->description }}
            </p>
        @endif

    </div>

    <div class="mt-8 rounded-xl border border-white/10 bg-white/[0.03] p-8">

        @if ($cell->type === 'text')

            <h2 class="mb-4 text-sm font-medium text-gray-400">
                Содержимое ячейки
            </h2>

            <div class="whitespace-pre-wrap break-words text-white">{{ $cell->content }}</div>

        @elseif ($cell->type === 'secret')

            <h2 class="mb-4 text-sm font-medium text-gray-400">
                Секретные данные
            </h2>

            <div class="whitespace-pre-wrap break-words text-white">{{ $cell->content }}</div>

        @elseif ($cell->type === 'file')

    <h2 class="mb-4 text-sm font-medium text-gray-400">
        Загруженный файл
    </h2>

    <p class="text-white">
        {{ $cell->file_name }}
    </p>

    <p class="mt-2 text-sm text-gray-500">
        Размер:
        {{ $cell->file_size
            ? number_format($cell->file_size / 1024, 1) . ' КБ'
            : 'Неизвестен' }}
    </p>

    <p class="mt-2 text-sm text-gray-500">
        Тип: {{ $cell->file_mime }}
    </p>

    <a href="{{ route('cells.download', $cell->id) }}"
       class="mt-6 inline-block rounded-lg bg-white px-5 py-2.5 text-sm font-medium text-black transition hover:bg-gray-200">
        Скачать файл
    </a>

        @endif

    </div>
    
    <div class="mt-6 rounded-xl border border-white/10 bg-white/[0.02] p-6">

        <h2 class="text-lg font-medium">
            Информация о ячейке
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Дата создания</p>
                <p class="mt-1 text-white">
                    {{ $cell->created_at->format('d.m.Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Срок действия</p>
                <p class="mt-1 text-white">
                    {{ $cell->expires_at
                        ? $cell->expires_at->format('d.m.Y H:i')
                        : 'Без ограничений' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Количество открытий</p>
                <p class="mt-1 text-white">
                    {{ $cell->opens_count }} / {{ $cell->max_opens ?? '∞' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Защита паролем</p>
                <p class="mt-1 text-white">
                    {{ $cell->password_hash ? 'Включена' : 'Отключена' }}
                </p>
            </div>
@if ($cell->share_token)
    <div class="mt-8 border-t border-white/10 pt-6">
        <h2 class="text-sm font-medium text-white">
            Ссылка для получателя
        </h2>

        <p class="mt-2 break-all text-sm text-gray-400">
            {{ url('/share/' . $cell->share_token) }}
        </p>

        <button
            type="button"
            onclick="navigator.clipboard.writeText('{{ url('/share/' . $cell->share_token) }}')"
            class="mt-4 rounded-lg border border-white/20 px-4 py-2 text-sm text-white transition hover:bg-white/10 cursor-pointer">
            Копировать ссылку
        </button>
    </div>
@endif
        </div>

    </div>
<form action="{{ route('cells.destroy', $cell->id) }}" method="POST" class="mt-6">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="rounded-lg border border-red-500/30 px-5 py-2.5 text-sm font-medium text-red-400 transition hover:bg-red-500/10 cursor-pointer"
        onclick="return confirm('Ты действительно хочешь удалить эту ячейку?')"
    >
        Удалить ячейку
    </button>
</form>
</div>

@endsection
