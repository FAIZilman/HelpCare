<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('path_file');
            $table->integer('views');
            $table->foreignId('kategori_artikel_id')->constrained(
                table: 'kategori_articles',
                column: 'id'
            );
            $table->foreignId('author_id')->constrained(
                table: 'users',
                column: 'id'
            )->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('content');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->date('published_at')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};