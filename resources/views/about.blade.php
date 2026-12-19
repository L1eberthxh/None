
@extends('layouts.app')

@section('title', 'О проекте — None')

@section('content')

<x-navbar />

<!-- Hero -->
<section class="relative overflow-hidden border-b border-white/10">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(255,255,255,0.08),transparent_65%)]"></div>

    <div class="relative mx-auto max-w-7xl px-8 py-28 text-center">

        <p class="text-xs font-medium uppercase tracking-[0.35em] text-gray-500">
            О NONE
        </p>

        <h1 class="mt-8 text-5xl font-semibold tracking-tight md:text-7xl">
            Твои данные.
            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-500">
                Твои правила.
            </span>
        </h1>

        <p class="mx-auto mt-8 max-w-2xl text-base leading-8 text-gray-400 md:text-lg">
            None — пространство для хранения и контролируемой передачи
            файлов, текста и конфиденциальной информации.
        </p>

        <a href="/register"
            class="mt-10 inline-block rounded-lg bg-white px-7 py-3.5 text-sm font-medium text-black transition hover:bg-gray-200">
            Начать пользоваться
        </a>

    </div>
</section>


<!-- Проблема -->
<section class="mx-auto max-w-7xl px-8 py-24">

    <div class="max-w-3xl">
        <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
            ИДЕЯ
        </p>

        <h2 class="mt-5 text-3xl font-semibold tracking-tight md:text-4xl">
            Информация должна оставаться под твоим контролем.
        </h2>

        <p class="mt-6 leading-8 text-gray-400">
            Передача файлов и конфиденциальной информации стала
            обычной частью повседневной жизни. Но далеко не всегда
            стандартные способы обмена позволяют гибко управлять
            доступом к отправленным данным.
        </p>

        <p class="mt-4 leading-8 text-gray-400">
            Иногда необходимо передать документ только одному человеку,
            ограничить количество открытий или установить срок,
            в течение которого информация будет доступна.
        </p>
    </div>

</section>


<!-- Решение -->
<section class="border-y border-white/10 bg-white/[0.02]">

    <div class="mx-auto max-w-7xl px-8 py-24">

        <div class="max-w-2xl">
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
                НАШЕ РЕШЕНИЕ
            </p>

            <h2 class="mt-5 text-3xl font-semibold tracking-tight md:text-4xl">
                Знакомься с None.
            </h2>

            <p class="mt-5 leading-8 text-gray-400">
                В основе проекта лежит концепция защищённых ячеек —
                отдельных пространств, в которых пользователь может
                хранить и передавать различные виды информации.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="rounded-2xl border border-white/10 bg-black/40 p-7 transition hover:border-white/30">
                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-white/[0.06]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5" class="h-6 w-6 text-gray-300">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M7.5 9 12 13.5 16.5 9M12 13.5V3"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold">Файлы</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    Документы, изображения, архивы и другие цифровые материалы.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-black/40 p-7 transition hover:border-white/30">
                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-white/[0.06]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5" class="h-6 w-6 text-gray-300">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold">Текст</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    Заметки, сообщения и любая текстовая информация.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-black/40 p-7 transition hover:border-white/30">
                <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-white/[0.06]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5" class="h-6 w-6 text-gray-300">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-1.5 0h12a1.5 1.5 0 0 1 1.5 1.5v7.5a1.5 1.5 0 0 1-1.5 1.5h-12a1.5 1.5 0 0 1-1.5-1.5V12a1.5 1.5 0 0 1 1.5-1.5Z"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold">Секреты</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    Пароли, API-ключи и другая конфиденциальная информация.
                </p>
            </div>

        </div>

    </div>

</section>


<!-- Как работает -->
<section class="mx-auto max-w-7xl px-8 py-24">

    <div class="text-center">
        <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
            КАК ЭТО РАБОТАЕТ
        </p>

        <h2 class="mt-5 text-3xl font-semibold tracking-tight md:text-4xl">
            Всё просто. Три шага.
        </h2>
    </div>

    <div class="mt-16 grid grid-cols-1 gap-10 md:grid-cols-3">

        <div>
            <p class="text-4xl font-light text-gray-600">01</p>
            <h3 class="mt-5 text-xl font-semibold">Создай ячейку</h3>
            <p class="mt-3 text-sm leading-7 text-gray-500">
                Выбери тип содержимого и добавь необходимые данные.
            </p>
        </div>

        <div>
            <p class="text-4xl font-light text-gray-600">02</p>
            <h3 class="mt-5 text-xl font-semibold">Настрой доступ</h3>
            <p class="mt-3 text-sm leading-7 text-gray-500">
                Определи срок действия, лимит открытий и дополнительную защиту паролем.
            </p>
        </div>

        <div>
            <p class="text-4xl font-light text-gray-600">03</p>
            <h3 class="mt-5 text-xl font-semibold">Поделись</h3>
            <p class="mt-3 text-sm leading-7 text-gray-500">
                Передай доступ нужному человеку удобным способом.
            </p>
        </div>

    </div>

</section>


<!-- Принципы -->
<section class="border-y border-white/10 bg-white/[0.02]">

    <div class="mx-auto max-w-7xl px-8 py-24">

        <div class="max-w-2xl">
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
                НАШИ ПРИНЦИПЫ
            </p>

            <h2 class="mt-5 text-3xl font-semibold tracking-tight md:text-4xl">
                Меньше лишнего. Больше контроля.
            </h2> 
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2">

            <div>
                <h3 class="text-lg font-medium">Контроль доступа</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    Пользователь самостоятельно задаёт условия,
                    на которых содержимое ячейки может быть доступно.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-medium">Конфиденциальность</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    В основе концепции лежит стремление
                    к ответственному обращению с личными данными.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-medium">Простота</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    Понятный интерфейс позволяет создавать
                    и передавать ячейки без лишних действий.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-medium">Гибкость</h3>
                <p class="mt-3 text-sm leading-7 text-gray-500">
                    Разные типы содержимого и настройки доступа
                    под различные сценарии использования.
                </p>
            </div>

        </div>

    </div>

</section>


<!-- Финальный блок -->
<section class="mx-auto max-w-7xl px-8 py-28 text-center">

    <h2 class="text-3xl font-semibold tracking-tight md:text-5xl">
        Готов попробовать None?
    </h2>

    <p class="mx-auto mt-5 max-w-xl text-sm leading-7 text-gray-400">
        Создай свою первую ячейку и управляй передачей
        важной информации на собственных условиях.
    </p>

    <a href="/register"
        class="mt-9 inline-block rounded-lg bg-white px-7 py-3.5 text-sm font-medium text-black transition hover:bg-gray-200">
        Создать аккаунт
    </a>

</section>

@endsection
