<?php

namespace App\Filament\Resources\FeedingRecords;

use App\Filament\Resources\FeedingRecords\Pages\CreateFeedingRecord;
use App\Filament\Resources\FeedingRecords\Pages\EditFeedingRecord;
use App\Filament\Resources\FeedingRecords\Pages\ListFeedingRecords;
use App\Filament\Resources\FeedingRecords\Pages\ViewFeedingRecord;
use App\Filament\Resources\FeedingRecords\Schemas\FeedingRecordForm;
use App\Filament\Resources\FeedingRecords\Schemas\FeedingRecordInfolist;
use App\Filament\Resources\FeedingRecords\Tables\FeedingRecordsTable;
use App\Models\FeedingRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedingRecordResource extends Resource
{
    protected static ?string $model = FeedingRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $modelLabel = 'Registo de Alimentação';

    protected static ?string $pluralModelLabel = 'Registos de Alimentação';

    protected static ?string $navigationLabel = 'Alimentação';

    protected static string|\UnitEnum|null $navigationGroup = 'Ração e Alimentação';

    protected static ?int $navigationSort = 5;

    public static function getRecordTitle(?Model $record): string
    {
        if (! $record instanceof FeedingRecord) {
            return (string) ($record?->getKey() ?? '');
        }

        $flockName = $record->flock?->name ?? "Lote #{$record->flock_id}";
        $date = $record->fed_at?->format('d/m/Y H:i') ?? '';

        return trim("{$flockName} — {$date}");
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('alimentacao:listar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('alimentacao:visualizar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('alimentacao:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('alimentacao:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('alimentacao:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('alimentacao:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FeedingRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeedingRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedingRecordsTable::configure($table);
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
            'index' => ListFeedingRecords::route('/'),
            'create' => CreateFeedingRecord::route('/create'),
            'view' => ViewFeedingRecord::route('/{record}'),
            'edit' => EditFeedingRecord::route('/{record}/edit'),
        ];
    }
}
