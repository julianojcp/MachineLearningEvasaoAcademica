<?php

namespace App\Filament\Resources\Alunos\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AlunoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nome_aluno'),
                TextEntry::make('numero_presenca')
                    ->numeric(),
                TextEntry::make('numero_faltas')
                    ->numeric(),
                TextEntry::make('media_nota_todas_disciplinas')
                    ->numeric(),
                TextEntry::make('media_dias_atraso_mensalidades')
                    ->numeric(),
                TextEntry::make('media_acessos_mensais_plataforma_ead')
                    ->numeric(),
                TextEntry::make('risco')
                    ->placeholder('-'),
                TextEntry::make('probabilidade')
                    ->placeholder('-'),
                TextEntry::make('explicacao')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
