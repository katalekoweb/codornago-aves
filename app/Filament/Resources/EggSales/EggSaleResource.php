<?php

namespace App\Filament\Resources\EggSales;

use App\Filament\Resources\EggSales\Pages\CreateEggSale;
use App\Filament\Resources\EggSales\Pages\EditEggSale;
use App\Filament\Resources\EggSales\Pages\ListEggSales;
use App\Filament\Resources\EggSales\Pages\ViewEggSale;
use App\Filament\Resources\EggSales\Schemas\EggSaleForm;
use App\Filament\Resources\EggSales\Schemas\EggSaleInfolist;
use App\Filament\Resources\EggSales\Tables\EggSalesTable;
use App\Models\EggSale;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class EggSaleResource extends Resource
{
    protected static ?string $model = EggSale::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Ovos, Vendas e Financeiro';

    protected static ?string $modelLabel = 'Venda de Ovos';

    protected static ?string $pluralModelLabel = 'Vendas de Ovos';

    protected static ?string $recordTitleAttribute = 'sale_number';

    public static function getNavigationSort(): ?int
    {
        return 2;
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

    public static function canForceDelete(Model $record): bool
    {
        return auth()->user()?->can('vendas_ovos:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return EggSaleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EggSaleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EggSalesTable::configure($table);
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
            'index' => ListEggSales::route('/'),
            'create' => CreateEggSale::route('/create'),
            'view' => ViewEggSale::route('/{record}'),
            'edit' => EditEggSale::route('/{record}/edit'),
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
