<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DocFileResource\Pages;
use App\Models\DocFile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DocFileResource extends Resource
{
    protected static ?string $model = DocFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';

    protected static ?string $navigationLabel = 'Documents';

    protected static ?string $modelLabel = 'Document Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\Select::make('doc_type')->label('Type')->options(['id' => 'Id', 'tax' => 'Tax', 'home' => 'Home', 'medical' => 'Medical', 'other' => 'Other'])->required(),
                Forms\Components\TextInput::make('year')->label('Year')->numeric(),
                Forms\Components\Toggle::make('paper')->label('Paper original exists'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('doc_type')->label('Type')->badge()->searchable(),
                Tables\Columns\TextColumn::make('year')->label('Year')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('paper')->label('Paper original exists')->boolean(),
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
