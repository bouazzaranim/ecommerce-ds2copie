<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('benefits')->nullable();       // bienfaits des pierres
            $table->text('origin')->nullable();         // origine géographique
            $table->text('chakra')->nullable();         // chakra associé
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('weight')->nullable();       // ex: "150g"
            $table->string('dimensions')->nullable();   // ex: "5x3cm"
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();        // images supplémentaires
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
