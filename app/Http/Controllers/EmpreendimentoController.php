<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpreendimentoRequest;
use App\Http\Requests\UpdateEmpreendimentoRequest;
use App\Models\Empreendimento;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class EmpreendimentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Empreendimento::query()->select([
            'id',
            'descricao',
            'nome_abreviado',
            'cod_sap',
            'endereco',
            'dt_entrega',
            'perc_max_financiamento',
            'log_ativo',
            'logotipo_mime',
            'logotipo_thumb_mime',
            'updated_at',
        ]);

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($sub) use ($q) {
                $sub->where('descricao', 'like', "%{$q}%")
                    ->orWhere('nome_abreviado', 'like', "%{$q}%")
                    ->orWhere('cod_sap', 'like', "%{$q}%");
            });
        }

        $empreendimentos = $query
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('empreendimentos.index', compact('empreendimentos'));
    }

    public function create()
    {
        return view('empreendimentos.create');
    }

    public function store(StoreEmpreendimentoRequest $request)
    {
        $dados = $request->validated();

        Log::info('empreendimento.store.start', [
            'hasFile' => $request->hasFile('logotipo'),
            'allFiles' => array_keys($request->allFiles()),
        ]);

        unset($dados['logotipo']);

        if ($request->hasFile('logotipo')) {
            $dadosImagem = $this->montarDadosDaImagem($request->file('logotipo'));

            $dados['logotipo'] = $dadosImagem['logotipo'];
            $dados['logotipo_nome'] = $dadosImagem['logotipo_nome'];
            $dados['logotipo_mime'] = $dadosImagem['logotipo_mime'];
            $dados['logotipo_tamanho'] = $dadosImagem['logotipo_tamanho'];
            $dados['logotipo_thumb'] = $dadosImagem['logotipo_thumb'];
            $dados['logotipo_thumb_mime'] = $dadosImagem['logotipo_thumb_mime'];
            $dados['logotipo_thumb_tamanho'] = $dadosImagem['logotipo_thumb_tamanho'];

            Log::info('empreendimento.store.image_ready', [
                'nome' => $dados['logotipo_nome'],
                'mime' => $dados['logotipo_mime'],
                'tamanho_original' => $dados['logotipo_tamanho'],
                'thumb_mime' => $dados['logotipo_thumb_mime'],
                'thumb_tamanho' => $dados['logotipo_thumb_tamanho'],
            ]);
        }

        $empreendimento = Empreendimento::create($dados);
        $empreendimento->refresh();

        Log::info('empreendimento.store.end', [
            'id' => $empreendimento->id,
            'has_original' => !is_null($empreendimento->logotipo),
            'original_mime' => $empreendimento->logotipo_mime,
            'original_len' => $empreendimento->logotipo ? strlen($empreendimento->logotipo) : 0,
            'has_thumb' => !is_null($empreendimento->logotipo_thumb),
            'thumb_mime' => $empreendimento->logotipo_thumb_mime,
            'thumb_len' => $empreendimento->logotipo_thumb ? strlen($empreendimento->logotipo_thumb) : 0,
        ]);

        return redirect()
            ->route('empreendimentos.index')
            ->with('success', 'Empreendimento cadastrado com sucesso.');
    }

    public function show(Empreendimento $empreendimento)
    {
        return view('empreendimentos.show', compact('empreendimento'));
    }

    public function edit(Empreendimento $empreendimento)
    {
        return view('empreendimentos.edit', compact('empreendimento'));
    }

    public function update(UpdateEmpreendimentoRequest $request, Empreendimento $empreendimento)
    {
        Log::info('empreendimento.update.start', [
            'id' => $empreendimento->id,
            'hasFile' => $request->hasFile('logotipo'),
            'allFiles' => array_keys($request->allFiles()),
            'remover_logotipo' => $request->boolean('remover_logotipo'),
        ]);

        $dados = $request->validated();

        unset($dados['logotipo'], $dados['remover_logotipo']);

        if ($request->boolean('remover_logotipo')) {
            $dados['logotipo'] = null;
            $dados['logotipo_nome'] = null;
            $dados['logotipo_mime'] = null;
            $dados['logotipo_tamanho'] = null;
            $dados['logotipo_thumb'] = null;
            $dados['logotipo_thumb_mime'] = null;
            $dados['logotipo_thumb_tamanho'] = null;

            Log::info('empreendimento.update.remove_image', [
                'id' => $empreendimento->id,
            ]);
        }

        if ($request->hasFile('logotipo')) {
            $dadosImagem = $this->montarDadosDaImagem($request->file('logotipo'));

            $dados['logotipo'] = $dadosImagem['logotipo'];
            $dados['logotipo_nome'] = $dadosImagem['logotipo_nome'];
            $dados['logotipo_mime'] = $dadosImagem['logotipo_mime'];
            $dados['logotipo_tamanho'] = $dadosImagem['logotipo_tamanho'];
            $dados['logotipo_thumb'] = $dadosImagem['logotipo_thumb'];
            $dados['logotipo_thumb_mime'] = $dadosImagem['logotipo_thumb_mime'];
            $dados['logotipo_thumb_tamanho'] = $dadosImagem['logotipo_thumb_tamanho'];

            Log::info('empreendimento.update.image_ready', [
                'id' => $empreendimento->id,
                'nome' => $dados['logotipo_nome'],
                'mime' => $dados['logotipo_mime'],
                'tamanho_original' => $dados['logotipo_tamanho'],
                'thumb_mime' => $dados['logotipo_thumb_mime'],
                'thumb_tamanho' => $dados['logotipo_thumb_tamanho'],
            ]);
        }

        $empreendimento->fill($dados);
        $empreendimento->save();
        $empreendimento->refresh();

        Log::info('empreendimento.update.end', [
            'id' => $empreendimento->id,
            'has_original' => !is_null($empreendimento->logotipo),
            'original_mime' => $empreendimento->logotipo_mime,
            'original_len' => $empreendimento->logotipo ? strlen($empreendimento->logotipo) : 0,
            'has_thumb' => !is_null($empreendimento->logotipo_thumb),
            'thumb_mime' => $empreendimento->logotipo_thumb_mime,
            'thumb_len' => $empreendimento->logotipo_thumb ? strlen($empreendimento->logotipo_thumb) : 0,
        ]);

        return redirect()
            ->route('empreendimentos.index')
            ->with('success', 'Empreendimento atualizado com sucesso.');
    }

    public function destroy(Empreendimento $empreendimento)
    {
        $empreendimento->delete();

        return redirect()
            ->route('empreendimentos.index')
            ->with('success', 'Empreendimento excluído com sucesso.');
    }

    public function logotipo(Empreendimento $empreendimento)
    {
        if (!$empreendimento->logotipo || !$empreendimento->logotipo_mime) {
            abort(404);
        }

        return response($empreendimento->logotipo, 200)
            ->header('Content-Type', $empreendimento->logotipo_mime)
            ->header('Content-Length', (string) ($empreendimento->logotipo_tamanho ?? strlen($empreendimento->logotipo)))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function logotipoThumb(Empreendimento $empreendimento)
    {
        if (!$empreendimento->logotipo_thumb || !$empreendimento->logotipo_thumb_mime) {
            abort(404);
        }

        return response($empreendimento->logotipo_thumb, 200)
            ->header('Content-Type', $empreendimento->logotipo_thumb_mime)
            ->header('Content-Length', (string) ($empreendimento->logotipo_thumb_tamanho ?? strlen($empreendimento->logotipo_thumb)))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    private function montarDadosDaImagem(UploadedFile $arquivo): array
    {
        $conteudoOriginal = file_get_contents($arquivo->getRealPath());
        $thumbBinario = $this->gerarThumbnail($conteudoOriginal, 120, 120);

        return [
            'logotipo' => $conteudoOriginal,
            'logotipo_nome' => $arquivo->getClientOriginalName(),
            'logotipo_mime' => $arquivo->getMimeType(),
            'logotipo_tamanho' => $arquivo->getSize(),
            'logotipo_thumb' => $thumbBinario,
            'logotipo_thumb_mime' => 'image/jpeg',
            'logotipo_thumb_tamanho' => strlen($thumbBinario),
        ];
    }

    private function gerarThumbnail(string $binario, int $larguraMax, int $alturaMax): string
    {
        if (!\function_exists('imagecreatefromstring')) {
            abort(500, 'A extensão GD não está disponível no runtime atual.');
        }

        $imagemOriginal = \imagecreatefromstring($binario);

        if (!$imagemOriginal) {
            abort(422, 'Não foi possível processar a imagem enviada.');
        }

        $larguraOriginal = \imagesx($imagemOriginal);
        $alturaOriginal = \imagesy($imagemOriginal);

        $escala = min(
            $larguraMax / $larguraOriginal,
            $alturaMax / $alturaOriginal,
            1
        );

        $novaLargura = (int) round($larguraOriginal * $escala);
        $novaAltura = (int) round($alturaOriginal * $escala);

        $thumb = \imagecreatetruecolor($novaLargura, $novaAltura);

        $fundoBranco = \imagecolorallocate($thumb, 255, 255, 255);
        \imagefill($thumb, 0, 0, $fundoBranco);

        \imagecopyresampled(
            $thumb,
            $imagemOriginal,
            0,
            0,
            0,
            0,
            $novaLargura,
            $novaAltura,
            $larguraOriginal,
            $alturaOriginal
        );

        \ob_start();
        \imagejpeg($thumb, null, 85);
        $resultado = \ob_get_clean();

        \imagedestroy($imagemOriginal);
        \imagedestroy($thumb);

        if ($resultado === false) {
            abort(422, 'Falha ao gerar a miniatura da imagem.');
        }

        return $resultado;
    }
}