<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'image_path')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('image_path', 500)->nullable()->after('image_url');
            });
        }

        if (!Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->string('size', 30);
                $table->string('color', 80);
                $table->decimal('price', 10, 2);
                $table->unsignedInteger('stock')->default(0);
                $table->timestamps();
                $table->unique(['product_id', 'size', 'color']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        if (Schema::hasColumn('products', 'image_path')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }
    }
};
