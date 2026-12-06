<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcepcioneResource\Pages;
use App\Filament\Resources\AcepcioneResource\RelationManagers;
use App\Models\Acepcione;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcepcioneResource extends Resource
{
    protected static ?string $model = Acepcione::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // Establecer el título de página y el título en el menú
    protected static ?string $pluralModelLabel = 'Acepciones';

    // Establecer el título del botón agregar, el título de mi modal registrar, editar
    // y finalmente el título del modal ver
    protected static ?string $modelLabel = 'acepción';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('concepto')
                    ->required()
                    ->maxLength(75),
                Forms\Components\TextInput::make('definicion')
                    ->label('Definición')
                    ->required()
                    ->maxLength(630),
                Forms\Components\Select::make('concepto_vinculado')
                    ->label('Concepto vinculado')
                    ->options(fn() => Acepcione::query()->pluck('concepto', 'id'))
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('concepto')
                    ->searchable(),
                Tables\Columns\TextColumn::make('definicion')
                    ->label('Definición')
                    ->searchable(),
                Tables\Columns\TextColumn::make('conceptoVinculado.concepto')
                    ->numeric()
                    ->sortable()
                    ->searchable(['conceptoVinculado.concepto'])
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAcepciones::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
