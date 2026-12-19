<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CellController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SharedCellController;
use Illuminate\Support\Facades\Schedule;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', function() {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'store'])->name('store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/profile', function () {
    $user = User::query()->findOrFail(Auth::id());

    $cells = $user->cells()->latest()->get();

    $activeCells = $cells->filter(function ($cell) {
        $notExpired = !$cell->expires_at || $cell->expires_at->isFuture();

        $hasOpensLeft = $cell->max_opens === null
            || $cell->opens_count < $cell->max_opens;

        return $notExpired && $hasOpensLeft;
    });

    $expiredCells = $cells->count() - $activeCells->count();

    return view('profile', compact(
        'cells',
        'activeCells',
        'expiredCells'
    ));
})->middleware('auth')->name('profile');

Route::get('/create', function () {
    return view('cells.create');
})->middleware('auth')->name('create');
Route::post('/create', [CellController::class, 'store'])->middleware('auth')->name('cells.store');

Route::get('/cells/{id}', [CellController::class, 'show'])
    ->middleware('auth')
    ->name('cells.show');

Route::get('/settings', function ()  {
    return view('settings'); 
})->name('settings');

Route::get('/about', function() {
    return view('about');
})->name('about');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/cells/{id}/download', [CellController::class, 'download'])
    ->middleware('auth')
    ->name('cells.download');

Route::delete('/cells/{id}', [CellController::class, 'destroy'])
    ->middleware('auth')
    ->name('cells.destroy');

Route::get('/share/{token}', [SharedCellController::class, 'show'])
    ->name('cells.shared');

Route::get('/share/{token}/download', [SharedCellController::class, 'download'])
    ->name('cells.shared.download');

Route::post('/share/{token}/password', [SharedCellController::class, 'verifyPassword'])
    ->middleware('throttle:5,1')
    ->name('cells.shared.password');


// удаляет просроченные ячейки command. запускается каждую минуту
Schedule::command('cells:delete-expired')->everyMinute();


Route::get('/share/{token}/reveal', [SharedCellController::class, 'reveal'])
    ->middleware('throttle:30,1')
    ->name('cells.shared.reveal');
