<?php

namespace App\Http\Controllers;

use App\Models\Cell;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SharedCellController extends Controller
{
    public function show(string $token)
    {
        $result = DB::transaction(function () use ($token) {
            $cell = Cell::where('share_token', $token)
                ->lockForUpdate()
                ->first();

            if (!$cell) {
                return ['error' => 'Ячейка не найдена или была удалена.'];
            }

            if ($cell->expires_at && $cell->expires_at->isPast()) {
                return ['error' => 'Срок действия ячейки истёк.'];
            }

            if (
                $cell->max_opens !== null
                && $cell->opens_count >= $cell->max_opens
            ) {
                return ['error' => 'Лимит открытий этой ячейки исчерпан.'];
            }

            // Проверяем, прошёл ли получатель парольную защиту
            if (
                $cell->password_hash
                && !session()->get('shared_cell_unlocked_' . $cell->id)
            ) {
                return ['password_required' => true, 'cell' => $cell];
            }

            // Засчитываем успешное открытие
            $cell->increment('opens_count');

            return ['cell' => $cell];
        });

        if (isset($result['error'])) {
            return response()->view(
                'cells.unavailable',
                ['message' => $result['error']],
                410
            );
        }

        if (isset($result['password_required'])) {
            $cell = $result['cell'];

            return view('cells.password', compact('cell'));
        }

        $cell = $result['cell'];

        // Разрешаем скачивание файла в рамках этой открытой сессии
        session()->put('shared_cell_opened_' . $cell->id, true);

        return view('cells.shared', compact('cell'));
    }

    public function verifyPassword(Request $request, string $token)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $cell = Cell::where('share_token', $token)->first();

        if (!$cell) {
            return response()->view(
                'cells.unavailable',
                ['message' => 'Ячейка не найдена или была удалена.'],
                410
            );
        }

        if ($cell->expires_at && $cell->expires_at->isPast()) {
            return response()->view(
                'cells.unavailable',
                ['message' => 'Срок действия ячейки истёк.'],
                410
            );
        }

        if (
            $cell->max_opens !== null
            && $cell->opens_count >= $cell->max_opens
        ) {
            return response()->view(
                'cells.unavailable',
                ['message' => 'Лимит открытий этой ячейки исчерпан.'],
                410
            );
        }

        if (!Hash::check($request->password, $cell->password_hash)) {
            return back()->withErrors([
                'password' => 'Неверный пароль. Попробуй ещё раз.',
            ]);
        }

        // Запоминаем успешную проверку в сессии получателя
        session()->put('shared_cell_unlocked_' . $cell->id, true);

        return redirect()->route('cells.shared', $token);
    }

   
public function download(string $token)
{
    $cell = Cell::where('share_token', $token)->first();

    if (!$cell) {
        return response()->view(
            'cells.unavailable',
            ['message' => 'Ячейка не найдена или была удалена.'],
            410
        );
    }

    if ($cell->expires_at && $cell->expires_at->isPast()) {
        return response()->view(
            'cells.unavailable',
            ['message' => 'Срок действия ячейки истёк.'],
            410
        );
    }

    if (
        $cell->max_opens !== null
        && $cell->opens_count >= $cell->max_opens
    ) {
        return response()->view(
            'cells.unavailable',
            ['message' => 'Лимит открытий ячейки исчерпан.'],
            410
        );
    }

    if (
        $cell->password_hash
        && !session()->get('shared_cell_unlocked_' . $cell->id)
    ) {
        return redirect()->route('cells.shared', $token);
    }

    if (!session()->get('shared_cell_opened_' . $cell->id)) {
        return redirect()->route('cells.shared', $token);
    }

    if ($cell->type !== 'file') {
        abort(404);
    }

    if (!Storage::disk('local')->exists($cell->file_path)) {
        return response()->view(
            'cells.unavailable',
            ['message' => 'Файл больше не существует на сервере.'],
            410
        );
    }

    return response()->download(
        Storage::disk('local')->path($cell->file_path),
        $cell->file_name
    );
}





public function reveal(string $token)
{
    $cell = Cell::where('share_token', $token)->first();

    if (!$cell) {
        return response()->json([
            'message' => 'Ячейка не найдена.'
        ], 404);
    }

    if ($cell->expires_at && $cell->expires_at->isPast()) {
        return response()->json([
            'message' => 'Срок действия ячейки истёк.'
        ], 410);
    }

    if ($cell->type !== 'secret') {
        return response()->json([
            'message' => 'Эта ячейка не является секретом.'
        ], 403);
    }

    if (
        $cell->password_hash &&
        !session()->get('shared_cell_unlocked_' . $cell->id)
    ) {
        return response()->json([
            'message' => 'Сначала необходимо ввести пароль.'
        ], 403);
    }

    if (!session()->get('shared_cell_opened_' . $cell->id)) {
        return response()->json([
            'message' => 'Сначала откройте ячейку по ссылке.'
        ], 403);
    }

    return response()->json([
        'content' => $cell->content,
    ], 200, [
        'Cache-Control' => 'no-store, private',
    ]);
}



}
