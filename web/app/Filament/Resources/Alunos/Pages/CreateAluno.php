<?php

namespace App\Filament\Resources\Alunos\Pages;

use App\Actions\PredictEvasaoAction;
use App\Filament\Resources\Alunos\AlunoResource;
use App\Models\Aluno;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateAluno extends CreateRecord
{
    protected static string $resource = AlunoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $predict = new PredictEvasaoAction();

        try 
        {
            $result = $predict->execute(new Aluno($data));
        }
        catch(\Exception $e) {
            Notification::make()
                ->warning()
                ->title('Predict API')
                ->body('Ocorreu um erro ao executar predição de risco de evasão: '.$e->getMessage())
                ->send();

            $this->halt();
        }

        $data['risco'] = $result['risco'];
        $data['probabilidade'] = $result['probabilidades']['risco'];

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
