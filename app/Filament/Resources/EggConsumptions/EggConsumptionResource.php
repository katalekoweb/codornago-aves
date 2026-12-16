<?php

namespace App\Filament\Resources\EggConsumptions;

use App\Filament\Resources\EggConsumptions\Pages\CreateEggConsumption;
use App\Filament\Resources\EggConsumptions\Pages\EditEggConsumption;
use App\Filament\Resources\EggConsumptions\Pages\ListEggConsumptions;
use App\Filament\Resources\EggConsumptions\Pages\ViewEggConsumption;
use App\Filament\Resources\EggConsumptions\Schemas\EggConsumptionForm;
use App\Filament\Resources\EggConsumptions\Schemas\EggConsumptionInfolist;
use App\Filament\Resources\EggConsumptions\Tables\EggConsumptionsTable;
use App\Models\EggConsumption;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Override;
use UnitEnum;

class EggConsumptionResource extends Resource
{
    protected static ?string $model = EggConsumption::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBoxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Ovos, Vendas e Financeiro';

    protected static ?string $modelLabel = 'Consumo de Ovos';

    protected static ?string $pluralModelLabel = 'Consumo de Ovos';

    protected static ?string $recordTitleAttribute = 'id';

    #[Override]
    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('vendas_ovos:listar') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('vendas_ovos:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('vendas_ovos:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('vendas_ovos:editar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('vendas_ovos:visualizar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function canRestore(Model $record): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function canRestoreAny(): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function canForceDelete(Model $record): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function canForceDeleteAny(): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return EggConsumptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EggConsumptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EggConsumptionsTable::configure($table);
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
            'index' => ListEggConsumptions::route('/'),
            'create' => CreateEggConsumption::route('/create'),
            'view' => ViewEggConsumption::route('/{record}'),
            'edit' => EditEggConsumption::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
