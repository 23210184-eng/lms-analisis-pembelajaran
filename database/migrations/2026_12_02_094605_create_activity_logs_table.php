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
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('action', 40);
        $table->unsignedBigInteger('course_id')->nullable();
        $table->unsignedBigInteger('topic_id')->nullable();
        $table->unsignedBigInteger('material_id')->nullable();
        $table->unsignedInteger('duration_seconds')->default(0);
        $table->timestamps();

        $table->index(['user_id', 'created_at']);
    });
}

public function down(): void
{
    Schema::dropIfExists('activity_logs');
}
};

