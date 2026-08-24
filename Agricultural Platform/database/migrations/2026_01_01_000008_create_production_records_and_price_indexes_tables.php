<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('quantity', 12, 2);
            $table->string('unit')->default('طن');
            $table->date('production_date');
            $table->string('season')->nullable(); // الخريف, الشتوي, الصيفي
            $table->decimal('cultivated_area_feddan', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('price_indexes', function (Blueprint $table) {
            $table->id();
            $table->string('crop_name');
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('average_price', 12, 2);
            $table->decimal('minimum_price', 12, 2);
            $table->decimal('maximum_price', 12, 2);
            $table->decimal('reference_price', 12, 2);
            $table->decimal('change_percentage', 6, 2)->default(0);
            $table->string('unit')->default('طن');
            $table->date('date');
            $table->string('market_state')->default('مستقر');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_indexes');
        Schema::dropIfExists('production_records');
    }
};
