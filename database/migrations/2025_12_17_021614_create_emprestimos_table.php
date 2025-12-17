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
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('livro_id')
                ->constrained('livros')
                ->onDelete('restrict');

            $table->foreignId('funcionario_id')
                ->constrained('users')
                ->onDelete('restrict');

            $table->string('nome_leitor');
            $table->string('telefone_leitor', 20);

            $table->date('data_emprestimo');
            $table->date('data_prevista_devolucao')->nullable();
            $table->date('data_devolucao')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};
