<?php

namespace App\Actions;

use App\Models\Aluno;
use Illuminate\Support\Facades\Http;

class PredictEvasaoAction
{
    /**
     * Comunica na API Python enviando os dados do aluno e recebendo a previsão
     * @return bool | false
     */
    public function execute(Aluno $aluno)
    {
        try {
            $response = Http::withHeaders([
                    'x-api-key' => 'KeepItSimpleKey',
                    'Content-Type' => 'application/json',
                ])
                ->timeout(5)
                ->post('http://127.0.0.1:8001/predict', $aluno);
        }
        catch(\Exception $e) {
            throw new \Exception('Erro de conexão com a API');
        }

        if ($response->status() == 401) {
            throw new \Exception('Não autorizado');
        }

        if ($response->status() == 422) {
            throw new \Exception('Dados inconsistentes');
        }

        $result = $response->json();

        if (isset($result['risco'])) return $result;

        throw new \Exception('Erro desconhecido');
    }
}