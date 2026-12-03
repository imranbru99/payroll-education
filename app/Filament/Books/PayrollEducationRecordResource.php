<?php

namespace App\Filament\Books;

use App\Filament\Books\PayrollEducationRecordResource\Pages;
use App\Models\PayrollEducationRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollEducationRecordResource extends Resource
{
    protected static ?string $model = PayrollEducationRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Payroll Education';

    protected static ?string $modelLabel = 'Payroll Education';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pay_period')->label('Pay period')->required()->maxLength(180),
                Forms\Components\TextInput::make('worker_name')->label('Worker')->required()->maxLength(180),
                Forms\Components\TextInput::make('gross_pay')->label('Gross')->numeric(),
                Forms\Components\DatePicker::make('paid_on')->label('Paid on'),
                Forms\Components\Textarea::make('pay_note')->label('Pay note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_period')->label('Pay period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('worker_name')->label('Worker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gross_pay')->label('Gross')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('paid_on')->label('Paid on')->date()->sortable(),
                Tables\Columns\TextColumn::make('pay_note')->label('Pay note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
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
