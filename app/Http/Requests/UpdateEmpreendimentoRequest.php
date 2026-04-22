<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmpreendimentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'max:100'],
            'nome_abreviado' => ['required', 'string', 'max:20'],
            'cod_sap' => ['required', 'string', 'max:5'],
            'endereco' => ['required', 'string', 'max:100'],
            'dt_entrega' => ['required', 'date'],
            'perc_max_financiamento' => ['required', 'numeric'],
            'log_ativo' => ['required', 'boolean'],
            'logotipo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remover_logotipo' => ['nullable', 'boolean'],
        ];
    }
}