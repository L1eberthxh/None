<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Cell;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CellController extends Controller
{
    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:file,text,secret',
            'file' => 'required_if:type,file|nullable|file|max:10240',
            'content' => 'required_if:type,text|nullable|string',
            'secret' => 'required_if:type,secret|nullable|string',
            'expires_in' => 'required|in:1,24,168,never',
            'max_opens' => 'required|in:1,3,5,10,unlimited',
            'password_protected' => 'nullable|boolean',
            'access_password' => 'required_if:password_protected,1|nullable|string|min:6',
        ]);
        $expiresAt = match ($validated['expires_in']) {
            '1' => now()->addHour(),
            '24' => now()->addDay(),
            '168' => now()->addWeek(),
            'never' => null,
        };

        $maxOpens = $validated['max_opens'] === 'unlimited'
        ? null
        : (int) $validated['max_opens'];

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'expires_at' => $expiresAt,
            'max_opens' => $maxOpens,
            'opens_count' => 0,
            'content' => null,
            'share_token' => Str::random(48),
        ];

        if ($validated['type'] === 'text') {
            $data['content'] = $validated['content'];
        }
        if ($validated['type'] === 'secret') {
            $data['content'] = $validated['secret'];
        }
        if (!empty($validated['password_protected'])) {
            $data['password_hash'] = Hash::make($validated['access_password']);
        }
        if ($validated['type'] === 'file') {
            $file = $request->file('file');
            
            $data['file_path'] = $file->store('cells', 'local');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['file_mime'] = $file->getMimeType();
        }
        $request->user()->cells()->create($data);
        return redirect()->route('profile')->with('seccess', 'Ячейка успешно создана!');
    }
       public function show(Request $request, int $id)
{
    $cell = $request->user()
        ->cells()
        ->findOrFail($id);

    return view('cells.show', compact('cell'));
}
    public function download(Request $request, int $id)
{
    $cell = $request->user()
        ->cells()
        ->findOrFail($id);

    // Проверяем, что ячейка действительно содержит файл
    abort_if($cell->type !== 'file', 404);

    // Проверяем наличие файла в хранилище
    abort_unless(
        Storage::disk('local')->exists($cell->file_path),
        404,
        'Файл не найден'
    );

    // Отдаём файл пользователю для скачивания
    return response()->download(
    Storage::disk('local')->path($cell->file_path),
    $cell->file_name
    );
}

    public function destroy(Request $request, int $id)
{
    // Находим ячейку только среди ячеек текущего пользователя
    $cell = $request->user()
        ->cells()
        ->findOrFail($id);

    // Если ячейка содержит файл — удаляем его из хранилища
    if ($cell->type === 'file' && $cell->file_path) {
        Storage::disk('local')->delete($cell->file_path);
    }

    // Удаляем запись из базы данных
    $cell->delete();

    return redirect()
        ->route('profile')
        ->with('success', 'Ячейка успешно удалена');
}
}
