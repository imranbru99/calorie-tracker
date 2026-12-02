<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CalorieBiteResource\Pages;
use App\Models\CalorieBite;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CalorieBiteResource extends Resource
{
    protected static ?string $model = CalorieBite::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationLabel = 'Calories';

    protected static ?string $modelLabel = 'Calorie Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('food')->label('Food')->required()->maxLength(180),
                Forms\Components\TextInput::make('kcal')->label('Calories')->numeric(),
                Forms\Components\Select::make('slot')->label('Slot')->options(['breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner', 'snack' => 'Snack'])->required(),
                Forms\Components\Toggle::make('guessed')->label('Guessed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('food')->label('Food')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kcal')->label('Calories')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slot')->label('Slot')->badge()->searchable(),
                Tables\Columns\IconColumn::make('guessed')->label('Guessed')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
