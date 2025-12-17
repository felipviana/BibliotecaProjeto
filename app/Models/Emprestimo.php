<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Emprestimo extends Model
{
    protected $fillable =[
        'livro_id',
        'funcionario_id',
        'nome_leitor',
        'telefone_leitor',
        'data_emprestimo',
        'data_prevista_devolucao',
        'data_devolucao'
    ];

    protected $casts = [
        'data_emprestimo' => 'date',
        'data_prevista_devolucao' => 'date',
        'data_devolucao' => 'date',
    ];

    public function livro(): BelongsTo{
        return $this->belongsTo(Livro::class);
    }

    public function funcionario(): BelongsTo{
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }
}
