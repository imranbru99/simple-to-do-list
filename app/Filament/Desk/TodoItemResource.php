<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TodoItemResource\Pages;
use App\Models\TodoItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TodoItemResource extends Resource
{
    protected static ?string $model = TodoItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Inbox';

    protected static ?string $modelLabel = 'Simple To-Do List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\Select::make('bucket')->label('Bucket')->options(['home' => 'Home', 'errand' => 'Errand', 'work' => 'Work', 'waiting' => 'Waiting'])->required(),
                Forms\Components\Toggle::make('done')->label('Done'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bucket')->label('Bucket')->badge()->searchable(),
                Tables\Columns\IconColumn::make('done')->label('Done')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
