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
        Schema::create('user_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('communication')->default(50);
            $table->integer('grooming')->default(50);
            $table->integer('manner')->default(50);
            $table->integer('conversation')->default(50);
            $table->integer('consideration')->default(50);
            $table->integer('proactivity')->default(50);
            $table->decimal('total_score', 5, 1)->nullable();
            $table->text('note')->nullable();
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('evaluated_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'evaluated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_scores');
    }
};
