<?php

namespace App\Filament\Books;

use App\Filament\Books\ManufacturingEventPlannerRecordResource\Pages;
use App\Models\ManufacturingEventPlannerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManufacturingEventPlannerRecordResource extends Resource
{
    protected static ?string $model = ManufacturingEventPlannerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Manufacturing Event Planner';

    protected static ?string $modelLabel = 'Manufacturing Event Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('work_order_no')->label('Work order')->required()->maxLength(180),
                Forms\Components\TextInput::make('batch_code')->label('Batch')->required()->maxLength(180),
                Forms\Components\TextInput::make('qty_good')->label('Good quantity')->numeric(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('work_order_no')->label('Work order')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('batch_code')->label('Batch')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('qty_good')->label('Good quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
