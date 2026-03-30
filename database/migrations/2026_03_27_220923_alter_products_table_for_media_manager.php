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
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'featured_image')) {
                $table->renameColumn('featured_image', 'featured_image_url');
            }
            if (!Schema::hasColumn('products', 'featured_image_id')) {
                $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['featured_image_id']);
            $table->dropColumn('featured_image_id');
            $table->renameColumn('featured_image_url', 'featured_image');
        });
    }
};
