<label for="descricao">Descrição</label>
<input
    type="text"
    id="descricao"
    name="descricao"
    maxlength="100"
    value="{{ old('descricao', $empreendimento->descricao ?? '') }}"
>

<label for="nome_abreviado">Nome abreviado</label>
<input
    type="text"
    id="nome_abreviado"
    name="nome_abreviado"
    maxlength="20"
    value="{{ old('nome_abreviado', $empreendimento->nome_abreviado ?? '') }}"
>

<label for="cod_sap">Código SAP</label>
<input
    type="text"
    id="cod_sap"
    name="cod_sap"
    maxlength="5"
    value="{{ old('cod_sap', $empreendimento->cod_sap ?? '') }}"
>

<label for="endereco">Endereço</label>
<input
    type="text"
    id="endereco"
    name="endereco"
    maxlength="100"
    value="{{ old('endereco', $empreendimento->endereco ?? '') }}"
>

<label for="dt_entrega">Data de entrega</label>
<input
    type="date"
    id="dt_entrega"
    name="dt_entrega"
    value="{{ old('dt_entrega', isset($empreendimento) && $empreendimento->dt_entrega ? $empreendimento->dt_entrega->format('Y-m-d') : '') }}"
>

<label for="perc_max_financiamento">Percentual máximo de financiamento</label>
<input
    type="number"
    step="0.01"
    id="perc_max_financiamento"
    name="perc_max_financiamento"
    value="{{ old('perc_max_financiamento', $empreendimento->perc_max_financiamento ?? '') }}"
>

<label for="log_ativo">Ativo</label>
<select id="log_ativo" name="log_ativo">
    <option value="1" {{ old('log_ativo', $empreendimento->log_ativo ?? 1) == 1 ? 'selected' : '' }}>Sim</option>
    <option value="0" {{ old('log_ativo', $empreendimento->log_ativo ?? 1) == 0 ? 'selected' : '' }}>Não</option>
</select>

<label for="logotipo">Logotipo</label>
<input
    type="file"
    id="logotipo"
    name="logotipo"
    accept=".jpg,.jpeg,.png,.webp"
    onchange="previewLogotipo(event)"
>

@if (!empty($empreendimento?->logotipo_mime))
    <div style="margin: 12px 0;">
        <p>Imagem atual:</p>
        <img
            id="preview-logotipo"
            src="{{ route('empreendimentos.logotipo', $empreendimento->id) }}"
            alt="Logotipo"
            style="max-width: 180px; max-height: 180px; display: block; object-fit: contain;"
        >
    </div>
@else
    <div style="margin: 12px 0;">
        <p>Prévia:</p>
        <img
            id="preview-logotipo"
            src=""
            alt="Prévia do logotipo"
            style="max-width: 180px; max-height: 180px; display: none; object-fit: contain;"
        >
    </div>
@endif

@if (!empty($empreendimento?->logotipo_mime))
    <label style="display: flex; gap: 8px; align-items: center; margin-bottom: 16px;">
        <input type="checkbox" name="remover_logotipo" value="1">
        Remover logotipo atual
    </label>
@endif

<button type="submit">{{ $botao }}</button>
<a class="btn btn-secondary" href="{{ route('empreendimentos.index') }}">Voltar</a>

<script>
    function previewLogotipo(event) {
        const input = event.target;
        const img = document.getElementById('preview-logotipo');

        if (!input.files || !input.files[0]) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            img.src = e.target.result;
            img.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    }
</script>