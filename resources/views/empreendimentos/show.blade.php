@extends('layouts.app')

@section('title', 'Detalhes do Empreendimento')
@section('page_title', 'Detalhes do Empreendimento')

@section('content')
    <p><strong>ID:</strong> {{ $empreendimento->id }}</p>
    <p><strong>Descrição:</strong> {{ $empreendimento->descricao }}</p>
    <p><strong>Nome abreviado:</strong> {{ $empreendimento->nome_abreviado }}</p>
    <p><strong>Código SAP:</strong> {{ $empreendimento->cod_sap }}</p>
    <p><strong>Endereço:</strong> {{ $empreendimento->endereco }}</p>
    <p><strong>Data de entrega:</strong> {{ $empreendimento->dt_entrega?->format('d/m/Y') }}</p>
    <p><strong>% máximo financiamento:</strong> {{ $empreendimento->perc_max_financiamento }}</p>
    <p><strong>Ativo:</strong> {{ $empreendimento->log_ativo ? 'Sim' : 'Não' }}</p>

    <p><strong>Logotipo:</strong></p>
    @if ($empreendimento->logotipo_mime)
        <img
            src="{{ route('empreendimentos.logotipo', $empreendimento->id) }}?v={{ optional($empreendimento->updated_at)->timestamp }}"
            alt="Logotipo"
            style="max-width: 220px; max-height: 220px; object-fit: contain;"
        >
    @else
        <p>Sem imagem.</p>
    @endif

    <a class="btn btn-secondary" href="{{ route('empreendimentos.index') }}">Voltar</a>
    <a class="btn" href="{{ route('empreendimentos.edit', $empreendimento->id) }}">Editar</a>
@endsection