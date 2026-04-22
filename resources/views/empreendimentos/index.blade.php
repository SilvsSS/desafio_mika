@extends('layouts.app')

@section('title', 'Empreendimentos')
@section('page_title', 'Lista de Empreendimentos')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <a class="btn" href="{{ route('empreendimentos.create') }}">Novo empreendimento</a>

        <form method="GET" action="{{ route('empreendimentos.index') }}" style="display: flex; gap: 8px; align-items: center; margin: 0;">
            <input
                type="text"
                name="q"
                placeholder="Buscar por descrição, nome abreviado ou código SAP"
                value="{{ request('q') }}"
                style="margin: 0; min-width: 320px;"
            >
            <button type="submit">Buscar</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Logotipo</th>
                <th>Descrição</th>
                <th>Nome abreviado</th>
                <th>Código SAP</th>
                <th>Endereço</th>
                <th>Data entrega</th>
                <th>% Financiamento</th>
                <th>Ativo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($empreendimentos as $empreendimento)
                <tr>
                    <td>{{ $empreendimento->id }}</td>
                    <td>
                        @if ($empreendimento->logotipo_thumb_mime)
                            <img
                                src="{{ route('empreendimentos.logotipo_thumb', $empreendimento->id) }}?v={{ optional($empreendimento->updated_at)->timestamp }}"
                                alt="Logotipo"
                                style="max-width: 80px; max-height: 80px; object-fit: contain;"
                            >
                        @elseif ($empreendimento->logotipo_mime)
                            <img
                                src="{{ route('empreendimentos.logotipo', $empreendimento->id) }}?v={{ optional($empreendimento->updated_at)->timestamp }}"
                                alt="Logotipo"
                                style="max-width: 80px; max-height: 80px; object-fit: contain;"
                            >
                        @else
                            Sem imagem
                        @endif
                    </td>
                    <td>{{ $empreendimento->descricao }}</td>
                    <td>{{ $empreendimento->nome_abreviado }}</td>
                    <td>{{ $empreendimento->cod_sap }}</td>
                    <td>{{ $empreendimento->endereco }}</td>
                    <td>{{ $empreendimento->dt_entrega?->format('Y-m-d') }}</td>
                    <td>{{ $empreendimento->perc_max_financiamento }}</td>
                    <td>{{ $empreendimento->log_ativo ? 'Sim' : 'Não' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary" href="{{ route('empreendimentos.show', $empreendimento->id) }}">Ver</a>
                            <a class="btn btn-secondary" href="{{ route('empreendimentos.edit', $empreendimento->id) }}">Editar</a>

                            <form action="{{ route('empreendimentos.destroy', $empreendimento->id) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir este registro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Nenhum empreendimento cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $empreendimentos->links() }}
    </div>
@endsection