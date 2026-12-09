<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('category_id')->nullable();
            $table->string('title', 100);
            $table->text('body')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            $table->index(['user_id', 'updated_at']);
            $table->index(['user_id', 'category_id', 'updated_at']);
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign(['user_id', 'category_id'])
                ->references(['user_id', 'id'])
                ->on('categories')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
