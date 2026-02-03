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
        Schema::create('products', function (Blueprint $table) {
            $table->id();                    // Clé primaire
            $table->string('name');          // Nom du produit
            $table->text('description')->nullable(); // Description optionnelle
            $table->decimal('price', 8, 2);  // Prix (decimal pour précision)
            $table->integer('stock');        // Quantité en stock
            $table->boolean('active')->default(true); // Produit actif ou non

            // Clé étrangère vers categories
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->timestamps();            // created_at / updated_at
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
