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
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('overview')->nullable();
            $table->integer('duration_minutes')->default(120);
            $table->integer('max_participants')->default(20);
            $table->decimal('price', 10, 2)->nullable(); // 将来用のプレースホルダ
            $table->string('difficulty_level')->default('beginner'); // beginner, intermediate, advanced
            $table->json('prerequisites')->nullable();
            $table->json('materials')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
