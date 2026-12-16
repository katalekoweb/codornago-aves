<?php

namespace App\Filament\Resources\FeedingSchedules;

use App\Filament\Resources\FeedingSchedules\Pages\CreateFeedingSchedule;
use App\Filament\Resources\FeedingSchedules\Pages\EditFeedingSchedule;
use App\Filament\Resources\FeedingSchedules\Pages\ListFeedingSchedules;
use App\Filament\Resources\FeedingSchedules\Pages\ViewFeedingSchedule;
use App\Filament\Resources\FeedingSchedules\Schemas\FeedingScheduleForm;
use App\Filament\Resources\FeedingSchedules\Schemas\FeedingScheduleInfolist;
use App\Filament\Resources\FeedingSchedules\Tables\FeedingSchedulesTable;
use App\Models\FeedingSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedingScheduleResource extends Resource
{
    protected static ?string $model = FeedingSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Horário de Alimentação';

    protected static ?string $pluralModelLabel = 'Horários de Alimentação';

    protected static ?string $navigationLabel = 'Horários de Alimentação';

    protected static string|\UnitEnum|null $navigationGroup = 'Ração e Alimentação';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('horarios_alimentacao:listar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('horarios_alimentacao:visualizar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('horarios_alimentacao:criar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('horarios_alimentacao:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('horarios_alimentacao:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('horarios_alimentacao:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FeedingScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeedingScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedingSchedulesTable::configure($table);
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
            'index' => ListFeedingSchedules::route('/'),
            'create' => CreateFeedingSchedule::route('/create'),
            'view' => ViewFeedingSchedule::route('/{record}'),
            'edit' => EditFeedingSchedule::route('/{record}/edit'),
        ];
    }
}
