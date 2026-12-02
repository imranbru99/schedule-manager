<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ScheduleRowResource\Pages;
use App\Models\ScheduleRow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScheduleRowResource extends Resource
{
    protected static ?string $model = ScheduleRow::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Schedule';

    protected static ?string $modelLabel = 'Schedule Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('seq')->label('Order')->numeric(),
                Forms\Components\TextInput::make('label')->label('Label')->required()->maxLength(180),
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Toggle::make('fixed')->label('Fixed time'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('seq')->label('Order')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('label')->label('Label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('fixed')->label('Fixed time')->boolean(),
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
