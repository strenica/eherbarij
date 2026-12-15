<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropUnique(['garden_plant_id', 'action', 'due_on']);
            $table->index(['garden_plant_id', 'action', 'due_on']);
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropIndex(['garden_plant_id', 'action', 'due_on']);
            $table->unique(['garden_plant_id', 'action', 'due_on']);
        });
    }
};
