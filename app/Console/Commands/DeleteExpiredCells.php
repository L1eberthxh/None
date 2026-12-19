<?php

namespace App\Console\Commands;

use App\Models\Cell;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteExpiredCells extends Command
{
    protected $signature = 'cells:delete-expired';

    protected $description = 'Удаление просроченных ячеек и связанных файлов';

    public function handle(): int
    {
        $cells = Cell::whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        $deletedCount = 0;

        foreach ($cells as $cell) {
            if ($cell->type === 'file' && $cell->file_path) {
                Storage::disk('local')->delete($cell->file_path);
            }

            
            $cell->delete();

            $deletedCount++;
        }

        $this->info("Удалено просроченных ячеек: {$deletedCount}");

        return self::SUCCESS;
    }
}
