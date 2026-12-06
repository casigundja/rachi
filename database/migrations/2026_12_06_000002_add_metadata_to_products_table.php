<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'brand')) {
                $table->string('brand', 100)->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'badge')) {
                $table->string('badge', 60)->nullable()->after('brand');
            }
            if (!Schema::hasColumn('products', 'discount_percent')) {
                $table->string('discount_percent', 30)->nullable()->after('badge');
            }
            if (!Schema::hasColumn('products', 'specs')) {
                $table->text('specs')->nullable()->after('short_description');
            }
            if (!Schema::hasColumn('products', 'rating')) {
                $table->string('rating', 10)->nullable()->after('specs');
            }
            if (!Schema::hasColumn('products', 'reviews_count')) {
                $table->integer('reviews_count')->default(0)->after('rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('products', 'brand') ? 'brand' : null,
                Schema::hasColumn('products', 'badge') ? 'badge' : null,
                Schema::hasColumn('products', 'discount_percent') ? 'discount_percent' : null,
                Schema::hasColumn('products', 'specs') ? 'specs' : null,
                Schema::hasColumn('products', 'rating') ? 'rating' : null,
                Schema::hasColumn('products', 'reviews_count') ? 'reviews_count' : null,
            ]);
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
