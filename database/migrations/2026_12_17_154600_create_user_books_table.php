<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_books', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('book_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('status', [
                'want_to_read',
                'reading',
                'completed',
                'on_hold',
                'dropped'
            ])->default('want_to_read');

            $table->unsignedInteger('current_page')->default(0);
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('review')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->date('started_at')->nullable();
            $table->date('finished_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_books');
    }
};