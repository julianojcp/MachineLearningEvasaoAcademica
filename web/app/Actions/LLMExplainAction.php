<?php

namespace App\Actions;

use App\Models\Aluno;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class LLMExplainAction
{
    public function execute(Aluno $aluno)
    {
        $prompt = "Explique em até 30 palavras o risco de evasão do aluno considerando a probabilidade de deixar o curso e os dados a seguir: ";

        $dados = $aluno->toArray();
        unset($dados['id']);
        unset($dados['nome_aluno']);
        unset($dados['explicacao']);
        unset($dados['created_at']);
        unset($dados['updated_at']);

        $prompt = $prompt . collect($dados)
            ->map( fn ($valor, $chave) => "$chave = $valor")
            ->implode(', ');

        try {
            $response = Http::timeout(env('LLM_TIMEOUT'))->post(env('LLM_API_URL'), [
                'model' => env('LLM_MODEL', 'phi4-mini'),
                'prompt' => $prompt,
                'stream' => false,
            ]);
        }
        catch(ConnectionException $e) {
            throw new \Exception('Tempo de processamento excedido. Tente novamente.');
        }
        catch(\Exception $e) {
            throw new \Exception('Erro de conexão com o LLM');
        }

        if ($response->failed()) {
            throw new \Exception('Erro ao chamar LLM local: ' . $response->body());
        }

        $result = $response->json();

        if ($result['done'] == true) return $response->json('response');

        throw new \Exception('Erro desconhecido');
    }
}