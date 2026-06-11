<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'id_produto', 'nome', 'fabricante', 'preco', 'quantidade', 'estoque_minimo', 'peso', 'dimensoes_carga', 'destino', 'status'
    ];

    public function movimentos()
    {
        return $this->hasMany(Movimento::class);
    }
}
