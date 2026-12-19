
@extends('layouts.app')

@section('title', $cell->title)

@section('content')
<div class="mx-auto max-w-3xl px-6 py-16">

    <a href="{{ url('/') }}"
       class="text-sm text-gray-500 transition hover:text-white">
        None
    </a>

    <div class="mt-8 rounded-2xl border border-white/10 bg-white/[0.02] p-8">

        <p class="text-xs uppercase tracking-widest text-gray-500">
            Защищённая ячейка
        </p>

        <h1 class="mt-3 text-2xl font-semibold text-white">
            {{ $cell->title }}
        </h1>

        @if ($cell->description)
            <p class="mt-3 text-sm text-gray-400">
                {{ $cell->description }}
            </p>
        @endif

        <div class="mt-8 border-t border-white/10 pt-6">

            @if ($cell->type === 'text')

                <div class="whitespace-pre-wrap break-words text-sm leading-7 text-gray-200">{{ $cell->content }}</div>

            @elseif ($cell->type === 'secret')

                <div>
                    <p class="mb-4 text-sm text-gray-400">
                        Секретное сообщение. Нажми, чтобы раскрыть содержимое.
                    </p>

                    <button
                        type="button"
                        id="revealButton"
                        class="w-full rounded-xl border border-white/10 bg-white/[0.03] p-5 text-left transition hover:border-white/30 hover:bg-white/[0.06]"
                    >
                        <span id="secretMask" class="block break-all text-xl tracking-widest text-gray-400">
                            ••••••••••••••••••••
                        </span>

                        <span id="secretContent" class="hidden whitespace-pre-wrap break-words text-sm leading-7 text-white"></span>

                        <span id="revealLabel" class="mt-3 block text-xs text-gray-500">
                            Нажми, чтобы раскрыть
                        </span>
                    </button>

                    <p id="revealError" class="mt-3 hidden text-sm text-red-400"></p>
                </div>

                <script>
                    const revealButton = document.getElementById('revealButton');
                    const secretMask = document.getElementById('secretMask');
                    const secretContent = document.getElementById('secretContent');
                    const revealLabel = document.getElementById('revealLabel');
                    const revealError = document.getElementById('revealError');

                    let revealed = false;
                    let loadedContent = null;
                    let loading = false;

                    revealButton.addEventListener('click', async () => {
                        if (loading) return;

                        revealError.classList.add('hidden');

                        if (revealed) {
                            secretContent.classList.add('hidden');
                            secretMask.classList.remove('hidden');
                            revealLabel.textContent = 'Нажми, чтобы раскрыть';
                            revealed = false;
                            return;
                        }

                        loading = true;
                        revealLabel.textContent = 'Загрузка...';

                        try {
                            if (loadedContent === null) {
                                const revealUrl = "{{ route('cells.shared.reveal', $cell->share_token) }}";

                                const response = await fetch(revealUrl, {
                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                });

                                const data = await response.json();

                                if (!response.ok) {
                                    throw new Error(data.message || 'Не удалось получить секрет.');
                                }

                                loadedContent = data.content;
                            }

                            secretContent.textContent = loadedContent;
                            secretMask.classList.add('hidden');
                            secretContent.classList.remove('hidden');
                            revealLabel.textContent = 'Нажми, чтобы скрыть';
                            revealed = true;

                        } catch (error) {
                            revealError.textContent = error.message;
                            revealError.classList.remove('hidden');
                            revealLabel.textContent = 'Попробовать ещё раз';
                        } finally {
                            loading = false;
                        }
                    });
                </script>

            @elseif ($cell->type === 'file')

                <p class="text-sm text-gray-400">
                    Файл: {{ $cell->file_name }}
                </p>

                <a href="{{ route('cells.shared.download', $cell->share_token) }}"
                   class="mt-5 inline-block rounded-lg bg-white px-5 py-2.5 text-sm font-medium text-black transition hover:bg-gray-200">
                    Скачать файл
                </a>

            @endif

        </div>

        <div class="mt-8 border-t border-white/10 pt-5 text-xs text-gray-500">
            Открытий: {{ $cell->opens_count }}

            @if ($cell->max_opens !== null)
                / {{ $cell->max_opens }}
            @else
                / Без ограничений
            @endif
        </div>

    </div>
</div>
@endsection
