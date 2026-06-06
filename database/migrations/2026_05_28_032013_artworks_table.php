<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {

            $table->id('art_id');

            // admin relation
            $table->unsignedBigInteger('admin_id');

            $table->string('title');

            $table->text('description')->nullable();

            $table->string('image_path')->nullable();

            $table->enum('category', [
                'digital',
                'traditional',
                'fanart',
                'oc'
            ])->default('digital');

            $table->enum('status', [
                'draft',
                'published'
            ])->default('draft');

            $table->string('medium')->nullable();

            $table->integer('views')->default(0);

            $table->timestamps();

            // foreign key
            $table->foreign('admin_id')
                  ->references('admin_id')
                  ->on('admins')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
