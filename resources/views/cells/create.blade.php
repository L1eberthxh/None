
@extends('layouts.app')

@section('title', 'Создание ячейки — None')

@section('content')

<x-navbar />

<div class="mx-auto max-w-5xl px-8 py-12">

    <div class="mb-10">
        <p class="text-sm uppercase tracking-widest text-gray-500">
            Мое хранилище
        </p>

        <h1 class="mt-3 text-4xl font-semibold tracking-tight">
            Создание ячейки
        </h1>

        <p class="mt-3 text-gray-400">
            Создай защищённое пространство для хранения и передачи данных.
        </p>
    </div>

    <form action="{{ route('cells.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 p-4">
        <p class="mb-2 font-semibold text-red-400">
            Не удалось создать ячейку:
        </p>

        @foreach ($errors->all() as $error)
            <p class="text-sm text-red-300">{{ $error }}</p>
        @endforeach
    </div>
@endif
    <div class="rounded-2xl border border-white/10 bg-white/[0.02] p-8">

        <div>
            <h2 class="text-lg font-semibold">Основная информация</h2>
            <p class="mt-1 text-sm text-gray-500">
                Укажи название и тип содержимого ячейки.
            </p>
        </div>

        <div class="mt-8">
            <label class="text-sm text-gray-300">Название ячейки</label>
            <input
                type="text"
                name="title"
                required
                placeholder="Например, «Важные документы»"
                class="mt-2 w-full rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-white/30 "
            >
        </div>

        <div class="mt-6">
            <label class="text-sm text-gray-300">Описание</label>
            <textarea
                name="description"
                rows="3"
                placeholder="Кратко опиши содержимое ячейки..."
                class="mt-2 w-full resize-none rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-white/30"
            ></textarea>
        </div>

        <div class="mt-8">
            <h2 class="text-lg font-semibold">Тип содержимого</h2>
            <p class="mt-1 text-sm text-gray-500">
                Выбери, что планируешь хранить.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">

                <label class="cursor-pointer rounded-xl border border-white/10 bg-white/[0.02] p-5 transition hover:border-white/30 has-[:checked]:border-white/50 has-[:checked]:bg-white/[0.07]">                    <input type="radio" name="type" value="file" required class="accent-white">
                    <p class="mt-4 font-medium">Файлы</p>
                    <p class="mt-2 text-sm text-gray-500">Документы, изображения и архивы.</p>
                </label>

                <label class="required cursor-pointer rounded-xl border border-white/10 bg-white/[0.02] p-5 transition hover:border-white/30 has-[:checked]:border-white/50 has-[:checked]:bg-white/[0.07]">                    <input type="radio" name="type" value="text" class="accent-white">
                    <p class="mt-4 font-medium">Текст</p>
                    <p class="mt-2 text-sm text-gray-500">Заметки и текстовая информация.</p>
                </label>

                <label class="required cursor-pointer rounded-xl border border-white/10 bg-white/[0.02] p-5 transition hover:border-white/30 has-[:checked]:border-white/50 has-[:checked]:bg-white/[0.07]">                    <input type="radio" name="type" value="secret" class="accent-white">
                    <p class="mt-4 font-medium">Секреты</p>
                    <p class="mt-2 text-sm text-gray-500">Пароли, ключи и конфиденциальные данные.</p>
                </label>

            </div>
        </div>



    
<!-- Содержимое для файлов -->

<div data-content-panel="file" hidden class="mt-8">
    <h2 class="text-lg font-semibold">Загрузка файлов</h2>
    <p class="mt-1 text-sm text-gray-500">
        Выбери файл, который хочешь поместить в ячейку.
    </p>

    <label class="mt-5 flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-white/20 bg-white/[0.02] px-6 py-12 transition hover:border-white/40 hover:bg-white/[0.04]">

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="1.5"
             class="mb-4 h-10 w-10 text-gray-400">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 16V4m0 0L8 8m4-4 4 4M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>
        </svg>

        <span class="text-sm font-medium">
            Нажми, чтобы выбрать файл
        </span>

        <span class="mt-2 text-xs text-gray-500">
            PDF, DOCX, ZIP, PNG и другие форматы
        </span>

        <input type="file" name="file" id="cell-file" class="hidden">
    </label>

    <div id="file-info" hidden
         class="mt-4 rounded-xl border border-white/10 bg-white/[0.03] p-4">

        <p id="file-name" class="break-all text-sm font-medium text-white"></p>

        <p id="file-size" class="mt-1 text-xs text-gray-500"></p>
    </div>
</div>

<script>
    const fileInput = document.getElementById('cell-file');
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-name');
    const fileSize = document.getElementById('file-size');

    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            fileInfo.hidden = true;
            return;
        }

        fileName.textContent = file.name;

        const size = file.size / 1024;

        fileSize.textContent = size >= 1024
            ? (size / 1024).toFixed(2) + ' МБ'
            : size.toFixed(1) + ' КБ';

        fileInfo.hidden = false;
    });
</script>


<!-- Содержимое для текста -->
<div data-content-panel="text" hidden class="mt-8">
    <h2 class="text-lg font-semibold">Текстовое содержимое</h2>
    <p class="mt-1 text-sm text-gray-500">
        Введи текст, который будет храниться в ячейке.
    </p>

    <textarea
        name="content"
        rows="7"
        placeholder="Начни вводить текст..."
        class="mt-5 w-full resize-none rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-white/30"
    ></textarea>
</div>

<!-- Содержимое для секретов -->
<div data-content-panel="secret" hidden class="mt-8">
    <h2 class="text-lg font-semibold">Секретная информация</h2>
    <p class="mt-1 text-sm text-gray-500">
        Храни пароли, API-ключи и другую конфиденциальную информацию.
    </p>

    <input
        type="text"
        name="secret"
        placeholder="Введи секретную информацию..."
        autocomplete="off"
        class="mt-5 w-full rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-white/30 "
    >
</div>


<!-- Настройки доступа -->
<div class="mt-10 border-t border-white/10 pt-8">

    <div>
        <h2 class="text-lg font-semibold">Настройки доступа</h2>
        <p class="mt-1 text-sm text-gray-500">
            Контролируй срок хранения и доступ к содержимому ячейки.
        </p>
    </div>

    <!-- Срок действия -->
    <div class="mt-8">
        <label class="text-sm font-medium text-gray-300">
            Срок действия ячейки
        </label>

        <select name="expires_in"
            class="mt-3 w-full rounded-lg border border-white/10 bg-[#111] px-4 py-3 text-sm text-white outline-none focus:border-white/30">
            <option value="1">1 час</option>
            <option value="24" selected>24 часа</option>
            <option value="168">7 дней</option>
            <option value="never">Без ограничений</option>
        </select>
    </div>

    <!-- Лимит открытий -->
    <div class="mt-6">
        <label class="text-sm font-medium text-gray-300">
            Лимит открытий
        </label>

        <select name="max_opens"
            class="mt-3 w-full rounded-lg border border-white/10 bg-[#111] px-4 py-3 text-sm text-white outline-none focus:border-white/30">
            <option value="1">1 открытие</option>
            <option value="3">3 открытия</option>
            <option value="5" selected>5 открытий</option>
            <option value="10">10 открытий</option>
            <option value="unlimited">Без ограничений</option>
        </select>
    </div>

    <!-- Дополнительный пароль -->
   
<!-- Дополнительный пароль -->
<div class="mt-8 rounded-xl border border-white/10 bg-white/[0.02] p-5">

    <label for="passwordProtection"
        class="flex cursor-pointer items-center justify-between gap-4">

        <div>
            <p class="text-sm font-medium text-white">
                Дополнительный пароль
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Добавь ещё один уровень защиты ячейки.
            </p>
        </div>

        <!-- Переключатель -->
        <div class="relative shrink-0">
            <input
                type="checkbox"
                id="passwordProtection"
                name="password_protected"
                value="1"
                class="peer sr-only"
            >

            <div class="h-6 w-11 rounded-full border border-white/20 bg-white/10 transition
                        peer-checked:border-white/50 peer-checked:bg-white/30
                        peer-focus-visible:ring-2 peer-focus-visible:ring-white/40">
            </div>

            <div class="absolute left-1 top-1 h-4 w-4 rounded-full bg-gray-400 transition
                        peer-checked:translate-x-5 peer-checked:bg-white">
            </div>
        </div>
    </label>

    <!-- Поле пароля -->
    <div data-password-panel hidden class="mt-5">
        <label for="accessPassword"
            class="text-sm text-gray-300">
            Пароль для доступа
        </label>

        <input
            type="password"
            id="accessPassword"
            name="access_password"
            disabled
            placeholder="Придумай дополнительный пароль"
            class="mt-2 w-full rounded-lg border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-white/30"
        >
    </div>

</div>


</div>
    <div class="mt-8 flex justify-end">
    <button
        type="submit"
        class="rounded-lg bg-white px-6 py-3 text-sm font-medium text-black transition hover:bg-gray-200 cursor-pointer">
        Создать ячейку
    </button>
</div>
    </div>
    </form>
    

</div>

@endsection
