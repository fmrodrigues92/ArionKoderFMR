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
        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->string('actor_sub', 64)->nullable();
            $t->string('actor_email')->nullable();
            $t->string('entity_type'); // 'project' | 'task' | 'comment'
            $t->unsignedBigInteger('entity_id');
            $t->string('action'); // created|updated|status_changed|commented|assigned|archived...
            $t->json('before')->nullable();
            $t->json('after')->nullable();
            $t->timestamps();
            $t->index(['entity_type','entity_id']);
            $t->index(['action','created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
