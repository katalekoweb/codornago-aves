<?php

namespace App\Filament\Resources\FeedStocks;

use App\Filament\Resources\FeedStocks\Pages\CreateFeedStock;
use App\Filament\Resources\FeedStocks\Pages\EditFeedStock;
use App\Filament\Resources\FeedStocks\Pages\ListFeedStocks;
use App\Filament\Resources\FeedStocks\Pages\ViewFeedStock;
use App\Filament\Resources\FeedStocks\Schemas\FeedStockForm;
use App\Filament\Resources\FeedStocks\Schemas\FeedStockInfolist;
use App\Filament\Resources\FeedStocks\Tables\FeedStocksTable;
use App\Models\FeedStock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedStockResource extends Resource
{
    protected static ?string $model = FeedStock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $recordTitleAttribute = 'feed.name';

    protected static ?string $modelLabel = 'Stock de Ração';

    protected static ?string $pluralModelLabel = 'Stock de Rações';

    protected static ?string $navigationLabel = 'Stock de Ração';

    protected static string|\UnitEnum|null $navigationGroup = 'Ração e Alimentação';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('stock_racao:listar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('stock_racao:visualizar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('stock_racao:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('stock_racao:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('stock_racao:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('stock_racao:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FeedStockForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeedStockInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedStocksTable::configure($table);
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
            'index' => ListFeedStocks::route('/'),
            'create' => CreateFeedStock::route('/create'),
            'view' => ViewFeedStock::route('/{record}'),
            'edit' => EditFeedStock::route('/{record}/edit'),
        ];
    }
}
