<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 10);          // in | out | adjust | sale
            $t->integer('qty');              // perubahan bertanda (+/-)
            $t->integer('stock_after');
            $t->string('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('stock_movements'); }
};
