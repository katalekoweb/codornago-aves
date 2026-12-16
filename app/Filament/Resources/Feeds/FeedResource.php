<?php

namespace App\Filament\Resources\Feeds;

use App\Filament\Resources\Feeds\Pages\CreateFeed;
use App\Filament\Resources\Feeds\Pages\EditFeed;
use App\Filament\Resources\Feeds\Pages\ListFeeds;
use App\Filament\Resources\Feeds\Pages\ViewFeed;
use App\Filament\Resources\Feeds\Schemas\FeedForm;
use App\Filament\Resources\Feeds\Schemas\FeedInfolist;
use App\Filament\Resources\Feeds\Tables\FeedsTable;
use App\Models\Feed;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedResource extends Resource
{
    protected static ?string $model = Feed::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Ração';

    protected static ?string $pluralModelLabel = 'Rações';

    protected static ?string $navigationLabel = 'Rações';

    protected static string|\UnitEnum|null $navigationGroup = 'Ração e Alimentação';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('racoes:listar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('racoes:visualizar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('racoes:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('racoes:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('racoes:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('racoes:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FeedForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeedInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedsTable::configure($table);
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
            'index' => ListFeeds::route('/'),
            'create' => CreateFeed::route('/create'),
            'view' => ViewFeed::route('/{record}'),
            'edit' => EditFeed::route('/{record}/edit'),
        ];
    }
}
