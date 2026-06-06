<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artwork_tags', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('art_id');

            $table->string('tag_name');

            $table->timestamps();

            $table->foreign('art_id')
                  ->references('art_id')
                  ->on('artworks')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artwork_tags');
    }
};
