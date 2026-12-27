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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index()->constrained()->cascadeOnDelete();
            $table->string('name')->comment('キャラ名');
            $table->integer('gender')->nullable()->comment('キャラの性別');
            $table->string('role')->nullable()->comment('キャラの職業など役割');
            $table->string('backbone')->nullable()->comment('出身地や背景など');
            $table->string('description')->comment('キャラの説明');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
