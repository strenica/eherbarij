<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('slug')->unique();
            $table->string('name_sl');
            $table->string('name_lat');
            $table->string('family');
            $table->string('type');
            $table->string('search_text');
            $table->boolean('indoor')->default(false);

            $table->string('light');
            $table->string('water');
            $table->string('difficulty');
            $table->string('soil');
            $table->smallInteger('temp_min')->nullable();
            $table->smallInteger('temp_max')->nullable();
            $table->string('humidity');
            $table->string('size');

            $table->json('sowing')->nullable();
            $table->json('flowering')->nullable();
            $table->json('harvest')->nullable();

            $table->text('care');
            $table->text('diseases');
            $table->text('problems');
            $table->text('pets');
            $table->boolean('pets_toxic')->default(false);

            $table->string('cover_image')->nullable();
            $table->string('image_license')->nullable();
            $table->string('image_author')->nullable();
            $table->string('image_source_url')->nullable();

            $table->boolean('published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['light', 'water', 'difficulty']);
            $table->index(['type', 'indoor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
