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
        Schema::create('livros', function (Blueprint $table) {
            $table->id();

            $table->foreignId('autor_id')
                ->constrained('autores')
                ->onDelete('restrict');

            $table->string('titulo');
            $table->string('editora')->nullable();
            $table->date('data_lancamento')->nullable();
            $table->integer('estoque')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livros');
    }
};
