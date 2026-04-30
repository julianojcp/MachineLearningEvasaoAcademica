<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    protected $fillable = [
        'nome_aluno',
        'numero_presenca',
        'numero_faltas',
        'media_nota_todas_disciplinas',
        'media_dias_atraso_mensalidades',
        'media_acessos_mensais_plataforma_ead',
        'risco',
        'probabilidade',
        'explicacao'
    ];
}
