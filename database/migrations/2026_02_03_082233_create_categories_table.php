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
    Schema::create('categories', function (Blueprint $table) {
        $table->id();                    // Clé primaire
        $table->string('name');          // Nom du produit
        $table->text('description');     // Description
        $table->decimal('price', 8, 2);  // Prix
        $table->integer('stock');        // Stock
        $table->boolean('active')->default(true); // Actif ou non
        $table->timestamps();            // created_at / updated_at
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('categories');
}
};
