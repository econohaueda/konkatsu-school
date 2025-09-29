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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('seminar_id')->constrained()->onDelete('cascade');
            $table->string('reviewer_name');
            $table->string('reviewer_company')->nullable();
            $table->integer('rating')->comment('1-5の評価');
            $table->text('comment');
            $table->boolean('is_approved')->default(false);
            $table->boolean('show_company')->default(true);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            
            $table->index(['is_approved', 'created_at']);
            $table->index(['seminar_id', 'is_approved']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
