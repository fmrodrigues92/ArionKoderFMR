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
        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->enum('status', ['Planning','Active','On Hold','Completed'])->default('Planning');
            $t->string('project_manager_sub', 64)->nullable(); // PM of project
            $t->boolean('is_public')->default(true); // visibility (we will implement rule later)
            $t->timestamps();
            $t->softDeletes();
            $t->index(['organization_id','status']);
            $t->index(['organization_id','title']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
