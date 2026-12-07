<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('target_score')
                ->default(75)
                ->after('password');

            $table->boolean('notify_recommendations')
                ->default(true);

            $table->boolean('notify_deadlines')
                ->default(true);

            $table->boolean('notify_learning_reminders')
                ->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'target_score',
                'notify_recommendations',
                'notify_deadlines',
                'notify_learning_reminders',
            ]);
        });
    }
};
