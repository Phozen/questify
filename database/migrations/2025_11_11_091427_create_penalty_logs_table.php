<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penalty_logs', function (Blueprint $table) {
            $table->id();

            // Who received the penalty
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Optional task that caused the penalty
            $table->foreignId('task_id')->nullable()->constrained()->nullOnDelete();

            // Penalty values
            $table->integer('hp_lost')->default(0);

            // Optional reason (overdue, habit, manual, fail)
            $table->string('reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penalty_logs');
    }
};
