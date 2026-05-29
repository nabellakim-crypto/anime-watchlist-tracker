<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jikan_id')->nullable()->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('synopsis')->nullable();
            $table->json('genres')->nullable();
            $table->float('score', 4, 2)->nullable();
            $table->integer('runtime')->nullable();
            $table->integer('year')->nullable();
            $table->string('poster_url')->nullable();
            $table->string('background_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
