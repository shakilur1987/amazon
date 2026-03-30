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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('filename'); // e.g. dyson-v15.webp
            $table->string('path')->nullable(); // products/dyson-v15.webp
            $table->string('url')->nullable(); // Used for external AWS/Amazon sources
            $table->string('alt_text')->nullable(); // SEO metadata
            $table->unsignedInteger('size_bytes')->nullable();
            $table->string('mime_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
