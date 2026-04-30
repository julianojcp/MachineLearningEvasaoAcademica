<?php

namespace App\Filament\Resources\Alunos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AlunoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome_aluno')
                    ->required(),
                TextInput::make('numero_presenca')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('numero_faltas')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('media_nota_todas_disciplinas')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('media_dias_atraso_mensalidades')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('media_acessos_mensais_plataforma_ead')
                    ->required()
                    ->numeric()
                    ->default(0),
                // TextInput::make('risco'),
                // Textarea::make('explicacao')
                //     ->columnSpanFull(),
            ]);
    }
}
