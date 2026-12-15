<?php

namespace App\Filament\Resources\Flocks;

use App\Filament\Resources\Flocks\Pages\CreateFlock;
use App\Filament\Resources\Flocks\Pages\EditFlock;
use App\Filament\Resources\Flocks\Pages\ListFlocks;
use App\Filament\Resources\Flocks\Pages\ViewFlock;
use App\Filament\Resources\Flocks\Schemas\FlockForm;
use App\Filament\Resources\Flocks\Schemas\FlockInfolist;
use App\Filament\Resources\Flocks\Tables\FlocksTable;
use App\Models\Flock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class FlockResource extends Resource
{
    protected static ?string $model = Flock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Lote';

    protected static ?string $pluralModelLabel = 'Lotes';

    protected static ?string $navigationLabel = 'Lotes';

    protected static string|UnitEnum|null $navigationGroup = 'Aves e Lotes';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('lotes:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('lotes:criar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('lotes:visualizar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('lotes:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('lotes:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('lotes:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FlockForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FlockInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FlocksTable::configure($table);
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
            'index' => ListFlocks::route('/'),
            'create' => CreateFlock::route('/create'),
            'view' => ViewFlock::route('/{record}'),
            'edit' => EditFlock::route('/{record}/edit'),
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
