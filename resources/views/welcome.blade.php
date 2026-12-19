@extends('layouts.app')

@section('title', 'None')

@section('content')

<x-navbar />

<main>

    @if (session('succes'))
        <div>
            {{session('succes') }}
        </div>
        @endif
    <section class="relative isolate overflow-hidden px-6 pt-28 pb-20 text-center">

        <div class="pointer-events-none absolute inset-0 -z-10
        bg-[radial-gradient(ellipse_at_50%_0%, rgba(255, 255, 255, 0.07), transparent_60%)]">
        </div>

        <div class="mx-auto max-w-4xl">

        <div class="mb-8 inline-flex items-center gap-2 rounded-full
        border border-white/10 bg-white/[0.03] px-4 py-2">
    
        <span class="h-1.5 w-1.5 rounded-full bg-gray-300"></span>

        <span class="text-xs font-medium tracking-[3.2px] text-gray-400">
            Приватный обмен данными
        </span>
        </div>

        <h1 class="text-5xl font-semibold leading-tight tracking-tight
        text-white sm:text-6xl md:text-7xl">
        Твои данные.
        <span class="block bg-gradient-to-r from-white via-gray-300 to-gray-500
        bg-clip-text text-transparent">
        Твои правила.
        </span>
        </h1>
        {{-- Описание --}}
        <p class="mx-auto mt-8 max-w-2xl text-base leading-relaxed
        text-gray-400 sm:text-lg">
        Храни, передавай и контролируй доступ к своим данным.
        Файлы, текст и важная информация - в одном защищённом пространстве.
        </p>
        </div>
    </section>
    

<div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">

                    <a href="{{ route('create') }}"
                       class="group inline-flex items-center justify-center gap-2
                              rounded-lg bg-white px-7 py-3.5 text-sm font-semibold
                              text-black transition duration-300 hover:bg-gray-200">

                        Создать ячейку

                        <span class="transition-transform duration-300 group-hover:translate-x-1">
                            →
                        </span>

                    </a>

                    <a href="#features"
                       class="inline-flex items-center justify-center rounded-lg
                              border border-white/15 bg-white/[0.03] px-7 py-3.5
                              text-sm font-medium text-gray-300 transition duration-300
                              hover:border-white/30 hover:bg-white/[0.07] hover:text-white">

                        Узнать больше

                    </a>
                </div>
            </div>
        </section>
        <section id="featured" class="border-t border-white/5 px-6 py-24">

        <div class="mx-auto max-w-6xl">

        <div class="mb-14 text-center">
            <section id="features">
            <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">
               Всё важное. В одном месте.
            </h2>
            
            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-gray-400">
                Создавай ячейки для хранения и передачи информации.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div class="group rounded-2xl border border-white/10 bg-[#101010] p-8
                        transition duration-300
                        hover:-translate-y-1 hover:border-white/30
                        hover:bg-white/[0.03]
                        hover:shadow-[0_0_35px_rgba(255, 255, 255, 0.04)]">
                    <div class="mb-7 flex h-12 w-12 items-center justify-center
                                rounded-xl border border-white/10 bg-white/[0.03]
                                text-gray-300 trandition group-hover:border-white/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14 3.75v5h5M9 14h6M9 17h6"/>
                        </svg>
                      </div>
                    <h3 class="text-xl font-medium text-white">
                        Файлы
                    </h3>

                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-gray-400">
                        Документы, изображения и архивы.
                    </p>
            </div>
         <div class="group rounded-2xl border border-white/10 bg-[#101010] p-8
                                transition duration-300
                                hover:-translate-y-1 hover:border-white/30
                                hover:bg-white/[0.03]
                                hover:shadow-[0_0_35px_rgba(255,255,255,0.04)]">

                        <div class="mb-7 flex h-12 w-12 items-center justify-center
                                    rounded-xl border border-white/10 bg-white/[0.03]
                                    text-gray-300 transition group-hover:border-white/20">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M7 4h10M7 8h10M7 12h10M7 16h6"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 2.75h14a2 2 0 0 1 2 2v14.5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4.75a2 2 0 0 1 2-2Z"/>
                            </svg>

                        </div>

                        <h3 class="text-xl font-medium text-white">
                            Текст
                        </h3>

                        <p class="mt-3 max-w-sm text-sm leading-relaxed text-gray-400">
                            Заметки и текстовая информация.
                        </p>

                    </div>

                    {{-- Секретная информация карточка --}}
                    <div class="group rounded-2xl border border-white/10 bg-[#101010] p-8
                                transition duration-300
                                hover:-translate-y-1 hover:border-white/30
                                hover:bg-white/[0.03]
                                hover:shadow-[0_0_35px_rgba(255,255,255,0.04)]
                                md:col-span-2">

                        <div class="flex flex-col gap-8 sm:flex-row sm:items-center">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center
                                        rounded-xl border border-white/10 bg-white/[0.03]
                                        text-gray-300 transition group-hover:border-white/20">

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.5" viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
                                </svg>

                            </div>

                            <div>
                                <h3 class="text-xl font-medium text-white">
                                    Секретная информация
                                </h3>

                                <p class="mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                                    Пароли, API-ключи и другие конфиденциальные данные.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>
        </section>
                {{-- Security Section --}}
        <section id="security" class="relative overflow-hidden border-t border-white/5 px-6 py-24">

            {{-- Background Glow --}}
            <div class="pointer-events-none absolute inset-0
                        bg-[radial-gradient(ellipse_at_50%_50%,rgba(255,255,255,0.04),transparent_65%)]">
            </div>

            <div class="relative mx-auto max-w-6xl">

                {{-- Heading --}}
                <div class="mx-auto mb-14 max-w-2xl text-center">

                    <p class="mb-5 text-xs font-medium tracking-[0.2em] text-gray-500">
                        КОНТРОЛЬ ДОСТУПА
                    </p>

                    <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                        Твои данные. Твои условия.
                    </h2>

                    <p class="mt-5 leading-relaxed text-gray-400">
                        Ты решаешь, кому доступны данные, как долго они хранятся
                        и когда доступ должен прекратиться.
                    </p>

                </div>

                <div class="grid gap-5 md:grid-cols-3">

                    <article class="rounded-2xl border border-white/10 bg-[#101010] p-7
                                    transition duration-300 hover:-translate-y-1
                                    hover:border-white/25">

                        <div class="mb-7 flex h-12 w-12 items-center justify-center
                                    rounded-xl border border-white/10 bg-white/[0.03]
                                    text-gray-300">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 stroke-width="1.5" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 7v5l3 2"/>
                            </svg>

                        </div>

                        <h3 class="text-lg font-medium text-white">
                            Срок действия
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Устанавливай время, в течение которого ячейка будет доступна получателю.
                        </p>

                    </article>

                    <article class="rounded-2xl border border-white/10 bg-[#101010] p-7
                                    transition duration-300 hover:-translate-y-1
                                    hover:border-white/25">

                        <div class="mb-7 flex h-12 w-12 items-center justify-center
                                    rounded-xl border border-white/10 bg-white/[0.03]
                                    text-gray-300">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                <circle cx="12" cy="12" r="2.5"/>
                            </svg>

                        </div>

                        <h3 class="text-lg font-medium text-white">
                            Лимит открытий
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Ограничивай количество просмотров и при необходимости используй одноразовый доступ.
                        </p>

                    </article>

                    {{-- Access Link --}}
                    <article class="rounded-2xl border border-white/10 bg-[#101010] p-7
                                    transition duration-300 hover:-translate-y-1
                                    hover:border-white/25">

                        <div class="mb-7 flex h-12 w-12 items-center justify-center
                                    rounded-xl border border-white/10 bg-white/[0.03]
                                    text-gray-300">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.72"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.72-1.72"/>
                            </svg>

                        </div>

                        <h3 class="text-lg font-medium text-white">
                            Персональная ссылка
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Передавай доступ к ячейке с помощью уникальной ссылки.
                        </p>

                    </article>

                </div>

            </div>

        </section>
    </main>

    <footer class="border-t border-white/10 bg-[#080808] px-6 py-10">

    <div class="mx-auto max-w-6xl">

    <div class="flex flex-col gap-6 sm:flew-row
                sm:items-center sm-justify-between">

                <a href="/"
                class="text-2xl font-semibold tracking-widest
                text-transparent bg-gradient-to-r from-white to-gray-500 bg-clip-text">
                NONE
            </a>
            <nav class="flex flex-wrap items-center gap-6">
                <a href="#features"
                class="text-sm text-grey-500 transition hover:text-white">
                Возможности
            </a>
            <a href="#security"
            class="text-sm text-gray-500 transition hover:text-white">
                Безопасность
            </a> 
            </nav>
     </div>

     <div class="mt-8 border-t border-white/5 pt-6">
        <div class="flex flex-col gap-3 sm:flex-row 
                    sm:items-center sm:justify-between">
            <p class="text-xs text-gray-600">
                Твои данные. Твои правила
            </p>        
            <p class="text-xs text-gray-600">
                © {{ date('Y') }} NONE. Все права защищены.
            </p>
        </div>
     </div>
                
    </div>
    </footer>

@endsection