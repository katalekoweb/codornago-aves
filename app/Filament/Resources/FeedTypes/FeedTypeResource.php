<?php

namespace App\Filament\Resources\FeedTypes;

use App\Filament\Resources\FeedTypes\Pages\CreateFeedType;
use App\Filament\Resources\FeedTypes\Pages\EditFeedType;
use App\Filament\Resources\FeedTypes\Pages\ListFeedTypes;
use App\Filament\Resources\FeedTypes\Pages\ViewFeedType;
use App\Filament\Resources\FeedTypes\Schemas\FeedTypeForm;
use App\Filament\Resources\FeedTypes\Schemas\FeedTypeInfolist;
use App\Filament\Resources\FeedTypes\Tables\FeedTypesTable;
use App\Models\FeedType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedTypeResource extends Resource
{
    protected static ?string $model = FeedType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Tipo de Ração';

    protected static ?string $pluralModelLabel = 'Tipos de Ração';

    protected static ?string $navigationLabel = 'Tipos de Ração';

    protected static string|\UnitEnum|null $navigationGroup = 'Ração e Alimentação';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('tipos_racao:listar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('tipos_racao:visualizar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('tipos_racao:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('tipos_racao:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('tipos_racao:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('tipos_racao:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FeedTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeedTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedTypesTable::configure($table);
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
            'index' => ListFeedTypes::route('/'),
            'create' => CreateFeedType::route('/create'),
            'view' => ViewFeedType::route('/{record}'),
            'edit' => EditFeedType::route('/{record}/edit'),
        ];
    }
}
