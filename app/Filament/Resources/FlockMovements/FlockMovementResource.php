<?php

namespace App\Filament\Resources\FlockMovements;

use App\Filament\Resources\FlockMovements\Pages\CreateFlockMovement;
use App\Filament\Resources\FlockMovements\Pages\EditFlockMovement;
use App\Filament\Resources\FlockMovements\Pages\ListFlockMovements;
use App\Filament\Resources\FlockMovements\Pages\ViewFlockMovement;
use App\Filament\Resources\FlockMovements\Schemas\FlockMovementForm;
use App\Filament\Resources\FlockMovements\Schemas\FlockMovementInfolist;
use App\Filament\Resources\FlockMovements\Tables\FlockMovementsTable;
use App\Models\FlockMovement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class FlockMovementResource extends Resource
{
    protected static ?string $model = FlockMovement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $modelLabel = 'Movimento de Lote';

    protected static ?string $pluralModelLabel = 'Movimentos de Lotes';

    protected static ?string $navigationLabel = 'Movimentos de Lotes';

    protected static string|UnitEnum|null $navigationGroup = 'Aves e Lotes';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('movimentos_lotes:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('movimentos_lotes:criar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('movimentos_lotes:visualizar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('movimentos_lotes:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('movimentos_lotes:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('movimentos_lotes:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FlockMovementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FlockMovementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FlockMovementsTable::configure($table);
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
            'index' => ListFlockMovements::route('/'),
            'create' => CreateFlockMovement::route('/create'),
            'view' => ViewFlockMovement::route('/{record}'),
            'edit' => EditFlockMovement::route('/{record}/edit'),
        ];
    }
}
