<?php

namespace App\Filament\Resources\VaccinationSchedules;

use App\Filament\Resources\VaccinationSchedules\Pages\CreateVaccinationSchedule;
use App\Filament\Resources\VaccinationSchedules\Pages\EditVaccinationSchedule;
use App\Filament\Resources\VaccinationSchedules\Pages\ListVaccinationSchedules;
use App\Filament\Resources\VaccinationSchedules\Pages\ViewVaccinationSchedule;
use App\Filament\Resources\VaccinationSchedules\Schemas\VaccinationScheduleForm;
use App\Filament\Resources\VaccinationSchedules\Schemas\VaccinationScheduleInfolist;
use App\Filament\Resources\VaccinationSchedules\Tables\VaccinationSchedulesTable;
use App\Models\VaccinationSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class VaccinationScheduleResource extends Resource
{
    protected static ?string $model = VaccinationSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static string|UnitEnum|null $navigationGroup = 'Vacinas';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationLabel(): string
    {
        return 'Agendas de vacinação';
    }

    public static function getModelLabel(): string
    {
        return 'Agenda de vacinação';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Agendas de vacinação';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('vacinacao_agendas:listar') ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('vacinacao_agendas:listar') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('vacinacao_agendas:criar') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('vacinacao_agendas:visualizar') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('vacinacao_agendas:editar') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('vacinacao_agendas:eliminar') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->can('vacinacao_agendas:eliminar') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return VaccinationScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VaccinationScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VaccinationSchedulesTable::configure($table);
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
            'index' => ListVaccinationSchedules::route('/'),
            'create' => CreateVaccinationSchedule::route('/create'),
            'view' => ViewVaccinationSchedule::route('/{record}'),
            'edit' => EditVaccinationSchedule::route('/{record}/edit'),
        ];
    }
}
