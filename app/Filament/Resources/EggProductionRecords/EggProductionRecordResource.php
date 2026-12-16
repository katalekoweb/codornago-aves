<?php

namespace App\Filament\Resources\EggProductionRecords;

use App\Filament\Resources\EggProductionRecords\Pages\CreateEggProductionRecord;
use App\Filament\Resources\EggProductionRecords\Pages\EditEggProductionRecord;
use App\Filament\Resources\EggProductionRecords\Pages\ListEggProductionRecords;
use App\Filament\Resources\EggProductionRecords\Pages\ViewEggProductionRecord;
use App\Filament\Resources\EggProductionRecords\Schemas\EggProductionRecordForm;
use App\Filament\Resources\EggProductionRecords\Schemas\EggProductionRecordInfolist;
use App\Filament\Resources\EggProductionRecords\Tables\EggProductionRecordsTable;
use App\Models\EggProductionRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class EggProductionRecordResource extends Resource
{
    protected static ?string $model = EggProductionRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Ovos, Vendas e Financeiro';

    protected static ?string $modelLabel = 'Registo de Produção de Ovos';

    protected static ?string $pluralModelLabel = 'Produção de Ovos';

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('producao_ovos:listar') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('producao_ovos:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('producao_ovos:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('producao_ovos:editar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('producao_ovos:visualizar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('producao_ovos:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('producao_ovos:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return EggProductionRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EggProductionRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EggProductionRecordsTable::configure($table);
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
            'index' => ListEggProductionRecords::route('/'),
            'create' => CreateEggProductionRecord::route('/create'),
            'view' => ViewEggProductionRecord::route('/{record}'),
            'edit' => EditEggProductionRecord::route('/{record}/edit'),
        ];
    }
}
