<?php

namespace App\Filament\Books;

use App\Filament\Books\SoftwareCompanyProjectRecordResource\Pages;
use App\Models\SoftwareCompanyProjectRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SoftwareCompanyProjectRecordResource extends Resource
{
    protected static ?string $model = SoftwareCompanyProjectRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Software Company Project';

    protected static ?string $modelLabel = 'Software Company Project';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_code')->label('Job code')->required()->maxLength(180),
                Forms\Components\TextInput::make('client_name')->label('Client')->required()->maxLength(180),
                Forms\Components\Select::make('job_state')->label('Job state')->options(['lead' => 'Lead', 'active' => 'Active', 'hold' => 'Hold', 'closed' => 'Closed'])->required(),
                Forms\Components\TextInput::make('job_title')->label('Job title')->required()->maxLength(180),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_code')->label('Job code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('client_name')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('job_state')->label('Job state')->badge()->searchable(),
                Tables\Columns\TextColumn::make('job_title')->label('Job title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
