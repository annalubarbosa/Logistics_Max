<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimento extends Model
{
    protected $fillable = [
        'id_produto', 'tipo', 'quantidade', 'data_movimentacao'
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto' );
    }
}

