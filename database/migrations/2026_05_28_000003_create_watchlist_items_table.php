<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watchlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('watchable');
            $table->enum('status', ['watching', 'completed', 'on_hold', 'dropped'])->default('watching');
            $table->tinyInteger('rating')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'watchable_id', 'watchable_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watchlist_items');
    }
};
