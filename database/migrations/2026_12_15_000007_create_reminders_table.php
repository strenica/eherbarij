<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garden_plant_id')->constrained()->cascadeOnDelete();
            $table->string('action');
            $table->date('due_on');
            $table->date('completed_on')->nullable();
            $table->boolean('notified')->default(false);
            $table->timestamps();

            $table->unique(['garden_plant_id', 'action', 'due_on']);
            $table->index(['due_on', 'completed_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
