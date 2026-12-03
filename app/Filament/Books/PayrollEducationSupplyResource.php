<?php

namespace App\Filament\Books;

use App\Filament\Books\PayrollEducationSupplyResource\Pages;
use App\Models\PayrollEducationSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollEducationSupplyResource extends Resource
{
    protected static ?string $model = PayrollEducationSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Payroll Education';

    protected static ?string $modelLabel = 'Suppliers · Payroll Education';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('tax_number')->label('Tax number')->required()->maxLength(180),
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\TextInput::make('pack_qty')->label('Pack quantity')->numeric(),
                Forms\Components\TextInput::make('last_cost')->label('Last cost')->numeric(),
                Forms\Components\DatePicker::make('next_delivery')->label('Next delivery'),
                Forms\Components\Toggle::make('quality_ok')->label('Quality ok'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tax_number')->label('Tax number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pack_qty')->label('Pack quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_cost')->label('Last cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_delivery')->label('Next delivery')->date()->sortable(),
                Tables\Columns\IconColumn::make('quality_ok')->label('Quality ok')->boolean(),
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
