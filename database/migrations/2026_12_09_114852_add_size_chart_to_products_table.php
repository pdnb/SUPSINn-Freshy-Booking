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
            $table->string('size_chart_path')->nullable()->after('requires_booking');
        });

        Schema::table('product_components', function (Blueprint $table) {
            $table->string('size_chart_path')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('size_chart_path');
        });

        Schema::table('product_components', function (Blueprint $table) {
            $table->dropColumn('size_chart_path');
        });
    }
};
