<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dinossauro extends Model
{
    use HasFactory;

    protected $table = 'dinossauros';

    protected $fillable = [
        'nome',
        'periodo',
        'dieta',
        'comprimento',
        'peso',
        'descricao',
        'imagem_url',
        'tipo_cadastro'
    ];
}
