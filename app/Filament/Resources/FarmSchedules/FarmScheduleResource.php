<?php

namespace App\Filament\Resources\FarmSchedules;

use App\Filament\Resources\FarmSchedules\Pages\CreateFarmSchedule;
use App\Filament\Resources\FarmSchedules\Pages\EditFarmSchedule;
use App\Filament\Resources\FarmSchedules\Pages\ListFarmSchedules;
use App\Filament\Resources\FarmSchedules\Pages\ViewFarmSchedule;
use App\Filament\Resources\FarmSchedules\Schemas\FarmScheduleForm;
use App\Filament\Resources\FarmSchedules\Schemas\FarmScheduleInfolist;
use App\Filament\Resources\FarmSchedules\Tables\FarmSchedulesTable;
use App\Models\FarmSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FarmScheduleResource extends Resource
{
    protected static ?string $model = FarmSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationLabel(): string
    {
        return 'Agenda';
    }

    public static function getModelLabel(): string
    {
        return 'Evento da agenda';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Agenda';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('agenda:listar') ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('agenda:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('agenda:criar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('agenda:visualizar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('agenda:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('agenda:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('agenda:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return FarmScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FarmScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FarmSchedulesTable::configure($table);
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
            'index' => ListFarmSchedules::route('/'),
            'create' => CreateFarmSchedule::route('/create'),
            'view' => ViewFarmSchedule::route('/{record}'),
            'edit' => EditFarmSchedule::route('/{record}/edit'),
        ];
    }
}
