<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('products',function(Blueprint $table){ $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('name',150); $table->string('category',80); $table->string('size',30)->nullable(); $table->text('description'); $table->decimal('price',10,2); $table->string('image_url',500)->nullable(); $table->enum('status',['Available','Unavailable'])->default('Available'); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('products'); }
};
