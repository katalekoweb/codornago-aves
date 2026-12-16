<?php

namespace App\Filament\Resources\EggIncubations;

use App\Filament\Resources\EggIncubations\Pages\CreateEggIncubation;
use App\Filament\Resources\EggIncubations\Pages\EditEggIncubation;
use App\Filament\Resources\EggIncubations\Pages\ListEggIncubations;
use App\Filament\Resources\EggIncubations\Pages\ViewEggIncubation;
use App\Filament\Resources\EggIncubations\Schemas\EggIncubationForm;
use App\Filament\Resources\EggIncubations\Schemas\EggIncubationInfolist;
use App\Filament\Resources\EggIncubations\Tables\EggIncubationsTable;
use App\Models\EggIncubation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class EggIncubationResource extends Resource
{
    protected static ?string $model = EggIncubation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static string|UnitEnum|null $navigationGroup = 'Ovos, Vendas e Financeiro';

    protected static ?string $modelLabel = 'Incubação de Ovos';

    protected static ?string $pluralModelLabel = 'Incubações de Ovos';

    protected static ?string $recordTitleAttribute = 'batch_code';

    public static function getNavigationSort(): ?int
    {
        return 4;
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

    public static function form(Schema $schema): Schema
    {
        return EggIncubationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EggIncubationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EggIncubationsTable::configure($table);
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
            'index' => ListEggIncubations::route('/'),
            'create' => CreateEggIncubation::route('/create'),
            'view' => ViewEggIncubation::route('/{record}'),
            'edit' => EditEggIncubation::route('/{record}/edit'),
        ];
    }
}
