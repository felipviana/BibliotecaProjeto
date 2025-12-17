<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livro extends Model
{

    protected $table = 'livros';

    protected $fillable =[
        'autor_id',
        'titulo',
        'editora',
        'data_lancamento',
        'estoque',
    ];

    protected $casts = [
        'data_lancamento' => 'date',
        'estoque' => 'integer',
    ];

    public function autor(): BelongsTo{
        return $this->belongsTo(\App\Models\Autor::class);
    }

    public function emprestimos(): HasMany{
        return $this->hasMany(Emprestimo::class);
    }
}
