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
        Schema::table('categories', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])->default('active');
        });

        Schema::table('products', function (Blueprint $table) {
            // Add new affiliate & Amazon-centric fields
            $table->string('brand')->nullable();
            $table->string('asin')->nullable();
            $table->text('short_description')->nullable(); 
            $table->longText('full_description')->nullable();
            $table->json('key_features')->nullable(); // Bullet points
            $table->json('pros')->nullable();
            $table->json('cons')->nullable();
            $table->decimal('rating', 3, 2)->nullable(); // e.g. 4.50
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'brand', 'asin', 'short_description', 'full_description', 
                'key_features', 'pros', 'cons', 'rating'
            ]);
        });
    }
};
