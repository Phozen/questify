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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            
            // 🧍 Relationship to user (the task owner)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // 🗂 Relationship to category (Habit, Daily, To-Do)
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            // 📝 Task details
            $table->string('title');
            $table->text('description')->nullable();
            
            // ⚙️ Task difficulty & type
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard'])->default('Easy');
            
            // 📅 Optional due date
            $table->date('due_date')->nullable();
            
            // 🎯 Status tracking
            $table->enum('status', ['Pending', 'Completed', 'Failed'])->default('Pending');
            
            // Default timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
