<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products','category_group')) {
                $table->string('category_group', 50)->nullable()->index();
            }
            if (!Schema::hasColumn('products','category_sub')) {
                $table->string('category_sub', 60)->nullable()->index();
            }
        });
    }
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products','category_group')) { $table->dropColumn('category_group'); }
            if (Schema::hasColumn('products','category_sub')) { $table->dropColumn('category_sub'); }
        });
    }
};