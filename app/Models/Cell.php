<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'description',
    'type',
    'content',
    'file_path',
    'file_name',
    'file_size',
    'file_mime',
    'expires_at',
    'max_opens',
    'opens_count',
    'password_hash',
    'share_token',
])]

class Cell extends Model
{
    protected function casts(): array {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
