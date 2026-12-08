<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('code', 50)->unique();
            $t->string('name');
            $t->unsignedBigInteger('price')->default(0);
            $t->integer('stock')->default(0);
            $t->integer('min_stock')->default(5);
            $t->string('unit', 20)->default('pcs');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('products'); }
};
