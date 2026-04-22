<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empreendimento extends Model
{
    protected $fillable = [
        'descricao',
        'nome_abreviado',
        'cod_sap',
        'endereco',
        'dt_entrega',
        'perc_max_financiamento',
        'log_ativo',
        'logotipo',
        'logotipo_nome',
        'logotipo_mime',
        'logotipo_tamanho',
        'logotipo_thumb',
        'logotipo_thumb_mime',
        'logotipo_thumb_tamanho',
    ];

    protected $casts = [
        'dt_entrega' => 'date',
        'log_ativo' => 'boolean',
        'perc_max_financiamento' => 'decimal:2',
    ];
}