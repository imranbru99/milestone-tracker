<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LifeMilestoneResource\Pages;
use App\Models\LifeMilestone;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LifeMilestoneResource extends Resource
{
    protected static ?string $model = LifeMilestone::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Milestones';

    protected static ?string $modelLabel = 'Milestone Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('milestone')->label('Milestone')->required()->maxLength(180),
                Forms\Components\DatePicker::make('hit_on')->label('Hit'),
                Forms\Components\TextInput::make('witness')->label('Who saw it')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('milestone')->label('Milestone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hit_on')->label('Hit')->date()->sortable(),
                Tables\Columns\TextColumn::make('witness')->label('Who saw it')->searchable()->sortable(),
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
