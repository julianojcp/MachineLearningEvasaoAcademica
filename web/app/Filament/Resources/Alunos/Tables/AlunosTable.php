<?php

namespace App\Filament\Resources\Alunos\Tables;

use App\Actions\LLMExplainAction;
use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class AlunosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable(),
                TextColumn::make('nome_aluno')
                    ->label('Nome')
                    ->searchable(),
                TextColumn::make('numero_presenca')
                    ->label('Presenças')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('numero_faltas')
                    ->label('Faltas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('media_nota_todas_disciplinas')
                    ->label('Nota média')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('media_dias_atraso_mensalidades')
                    ->label('Atraso médio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('media_acessos_mensais_plataforma_ead')
                    ->label('Acesso médio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('risco')
                    ->sortable()
                    ->searchable(),
                // TextColumn::make('created_at')
                //     ->label('Criado')
                //     ->dateTime('d/m/Y H:i:s')
                //     ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver'),
                Action::make('explain')
                    ->label('IA Explica')
                    ->icon('heroicon-o-information-circle')
                    ->modalHeading('Detalhes do Aluno')
                    ->modalContent(function ($record, LLMExplainAction $explain) {
                        
                        if ($record->explicacao == null) {
                            
                            try
                            {
                                $record->explicacao = $explain->execute($record);
                                $record->save();
                            }
                            catch(\Exception $e) {
                                Notification::make()
                                    ->warning()
                                    ->title('IA Explica')
                                    ->body('Ocorreu um erro ao executar IA: '.$e->getMessage())
                                    ->send();

                                $record->explicacao = 'Não foi possível gerar a explicação neste momento. Tente novamente mais tarde.';
                            }
                        }

                        return view(
                            'filament.modals.aluno-explain',
                            ['record' => $record]
                        );
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelAction(fn (Action $action) => $action->label('Fechar')),
                EditAction::make()
                    ->label('Editar')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
        }
}
