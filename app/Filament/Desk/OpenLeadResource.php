<?php

namespace App\Filament\Desk;

use App\Filament\Desk\OpenLeadResource\Pages;
use App\Models\OpenLead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OpenLeadResource extends Resource
{
    protected static ?string $model = OpenLead::class;

    protected static ?string $navigationIcon = 'heroicon-o-funnel';

    protected static ?string $navigationLabel = 'Leads';

    protected static ?string $modelLabel = 'Lead Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Name')->required()->maxLength(180),
                Forms\Components\Select::make('source')->label('Source')->options(['site' => 'Site', 'referral' => 'Referral', 'fair' => 'Fair', 'ad' => 'Ad'])->required(),
                Forms\Components\Select::make('heat')->label('Heat')->options(['cold' => 'Cold', 'warm' => 'Warm', 'hot' => 'Hot'])->required(),
                Forms\Components\DatePicker::make('next_call')->label('Next call'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->badge()->searchable(),
                Tables\Columns\TextColumn::make('heat')->label('Heat')->badge()->searchable(),
                Tables\Columns\TextColumn::make('next_call')->label('Next call')->date()->sortable(),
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
