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
        Schema::create('volleyball_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('category', 40);
            $table->text('content');
            $table->string('media_url', 2048)->nullable();
            $table->string('media_type', 20)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volleyball_posts');
    }
};
