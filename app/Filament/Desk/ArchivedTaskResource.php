<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ArchivedTaskResource\Pages;
use App\Models\ArchivedTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ArchivedTaskResource extends Resource
{
    protected static ?string $model = ArchivedTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Archive';

    protected static ?string $modelLabel = 'Task Archive';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\DatePicker::make('left_on')->label('Left the list'),
                Forms\Components\Select::make('reason')->label('Reason')->options(['done' => 'Done', 'dropped' => 'Dropped', 'moved' => 'Moved'])->required(),
                Forms\Components\Toggle::make('searchable')->label('Keep searchable'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('left_on')->label('Left the list')->date()->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Reason')->badge()->searchable(),
                Tables\Columns\IconColumn::make('searchable')->label('Keep searchable')->boolean(),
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
