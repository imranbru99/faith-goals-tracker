<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FaithAimResource\Pages;
use App\Models\FaithAim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaithAimResource extends Resource
{
    protected static ?string $model = FaithAim::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Aims';

    protected static ?string $modelLabel = 'Faith Goals Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('aim_name')->label('Aim')->required()->maxLength(180),
                Forms\Components\Select::make('season_name')->label('Season')->options(['advent' => 'Advent', 'lent' => 'Lent', 'ordinary' => 'Ordinary', 'summer' => 'Summer'])->required(),
                Forms\Components\DatePicker::make('review_on')->label('Review'),
                Forms\Components\TextInput::make('evidence')->label('Evidence you accept')->required()->maxLength(180),
                Forms\Components\Toggle::make('seen')->label('Seen this week'),
                Forms\Components\TextInput::make('weeks')->label('Weeks')->numeric(),
                Forms\Components\Textarea::make('review')->label('Review')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('aim_name')->label('Aim')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('season_name')->label('Season')->badge()->searchable(),
                Tables\Columns\TextColumn::make('review_on')->label('Review')->date()->sortable(),
                Tables\Columns\TextColumn::make('evidence')->label('Evidence you accept')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('seen')->label('Seen this week')->boolean(),
                Tables\Columns\TextColumn::make('weeks')->label('Weeks')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review')->label('Review')->limit(40)->toggleable(),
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
