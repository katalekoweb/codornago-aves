<?php

namespace App\Filament\Resources\FlockDailyRecords;

use App\Filament\Resources\FlockDailyRecords\Pages\CreateFlockDailyRecord;
use App\Filament\Resources\FlockDailyRecords\Pages\EditFlockDailyRecord;
use App\Filament\Resources\FlockDailyRecords\Pages\ListFlockDailyRecords;
use App\Filament\Resources\FlockDailyRecords\Pages\ViewFlockDailyRecord;
use App\Filament\Resources\FlockDailyRecords\Schemas\FlockDailyRecordForm;
use App\Filament\Resources\FlockDailyRecords\Schemas\FlockDailyRecordInfolist;
use App\Filament\Resources\FlockDailyRecords\Tables\FlockDailyRecordsTable;
use App\Models\FlockDailyRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class FlockDailyRecordResource extends Resource
{
    protected static ?string $model = FlockDailyRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'record_date';

    protected static ?string $modelLabel = 'Registo Diário';

    protected static ?string $pluralModelLabel = 'Registos Diários';

    protected static ?string $navigationLabel = 'Registos Diários';

    protected static string|UnitEnum|null $navigationGroup = 'Aves e Lotes';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('registos_diarios:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('registos_diarios:criar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('registos_diarios:visualizar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('registos_diarios:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('registos_diarios:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('registos_diarios:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FlockDailyRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FlockDailyRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FlockDailyRecordsTable::configure($table);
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
            'index' => ListFlockDailyRecords::route('/'),
            'create' => CreateFlockDailyRecord::route('/create'),
            'view' => ViewFlockDailyRecord::route('/{record}'),
            'edit' => EditFlockDailyRecord::route('/{record}/edit'),
        ];
    }
}
