<?php

namespace App\Filament\Resources\VaccinationRecords;

use App\Filament\Resources\VaccinationRecords\Pages\CreateVaccinationRecord;
use App\Filament\Resources\VaccinationRecords\Pages\EditVaccinationRecord;
use App\Filament\Resources\VaccinationRecords\Pages\ListVaccinationRecords;
use App\Filament\Resources\VaccinationRecords\Pages\ViewVaccinationRecord;
use App\Filament\Resources\VaccinationRecords\Schemas\VaccinationRecordForm;
use App\Filament\Resources\VaccinationRecords\Schemas\VaccinationRecordInfolist;
use App\Filament\Resources\VaccinationRecords\Tables\VaccinationRecordsTable;
use App\Models\VaccinationRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class VaccinationRecordResource extends Resource
{
    protected static ?string $model = VaccinationRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Vacinas';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationLabel(): string
    {
        return 'Registos de vacinação';
    }

    public static function getModelLabel(): string
    {
        return 'Registo de vacinação';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Registos de vacinação';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('vacinacoes:listar') ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('vacinacoes:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('vacinacoes:criar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('vacinacoes:visualizar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('vacinacoes:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('vacinacoes:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('vacinacoes:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return VaccinationRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VaccinationRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VaccinationRecordsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVaccinationRecords::route('/'),
            'create' => CreateVaccinationRecord::route('/create'),
            'view' => ViewVaccinationRecord::route('/{record}'),
            'edit' => EditVaccinationRecord::route('/{record}/edit'),
        ];
    }
}
