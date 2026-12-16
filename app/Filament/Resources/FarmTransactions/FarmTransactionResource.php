<?php

namespace App\Filament\Resources\FarmTransactions;

use App\Filament\Resources\FarmTransactions\Pages\CreateFarmTransaction;
use App\Filament\Resources\FarmTransactions\Pages\EditFarmTransaction;
use App\Filament\Resources\FarmTransactions\Pages\ListFarmTransactions;
use App\Filament\Resources\FarmTransactions\Pages\ViewFarmTransaction;
use App\Filament\Resources\FarmTransactions\Schemas\FarmTransactionForm;
use App\Filament\Resources\FarmTransactions\Schemas\FarmTransactionInfolist;
use App\Filament\Resources\FarmTransactions\Tables\FarmTransactionsTable;
use App\Models\FarmTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class FarmTransactionResource extends Resource
{
    protected static ?string $model = FarmTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'Ovos, Vendas e Financeiro';

    protected static ?string $modelLabel = 'Transação';

    protected static ?string $pluralModelLabel = 'Transações';

    protected static ?string $recordTitleAttribute = 'description';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('transacoes:listar') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('transacoes:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('transacoes:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('transacoes:editar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('transacoes:visualizar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('transacoes:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('transacoes:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FarmTransactionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FarmTransactionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FarmTransactionsTable::configure($table);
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
            'index' => ListFarmTransactions::route('/'),
            'create' => CreateFarmTransaction::route('/create'),
            'view' => ViewFarmTransaction::route('/{record}'),
            'edit' => EditFarmTransaction::route('/{record}/edit'),
        ];
    }
}
