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
        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->enum('priority', ['Low','Medium','High','Critical'])->default('Medium');
            $t->enum('status', ['Backlog','To Do','In Progress','Review','Done','Blocked'])->default('Backlog');
            $t->string('assignee_sub', 64)->nullable();
            $t->string('assignee_email')->nullable();
            $t->timestampTz('due_at')->nullable(); // always  UTC
            $t->string('due_tz', 64)->nullable();  // user's reference timezone
            $t->string('created_by_sub', 64)->nullable();
            $t->string('updated_by_sub', 64)->nullable();
            $t->timestamps();
            $t->softDeletes();
            // recommended indexes
            $t->index(['project_id']);
            $t->index(['status', 'priority']);
            $t->index(['assignee_sub']);
            $t->index(['project_id','status']);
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
