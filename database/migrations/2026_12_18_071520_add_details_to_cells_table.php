<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cells', function (Blueprint $table) {
    $table->text('description')->nullable();
    $table->longText('content')->nullable();

    $table->string('file_path')->nullable();
    $table->string('file_name')->nullable();
    $table->unsignedBigInteger('file_size')->nullable();
    $table->string('file_mime')->nullable();

    $table->timestamp('expires_at')->nullable();
    $table->unsignedInteger('max_opens')->nullable();
    $table->unsignedInteger('opens_count')->default(0);

    $table->string('password_hash')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cells', function (Blueprint $table) {
    $table->dropColumn([
        'description',
        'content',
        'file_path',
        'file_name',
        'file_size',
        'file_mime',
        'expires_at',
        'max_opens',
        'opens_count',
        'password_hash',
    ]);
});
    }
};
