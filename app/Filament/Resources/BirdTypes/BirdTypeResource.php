<?php

namespace App\Filament\Resources\BirdTypes;

use App\Filament\Resources\BirdTypes\Pages\CreateBirdType;
use App\Filament\Resources\BirdTypes\Pages\EditBirdType;
use App\Filament\Resources\BirdTypes\Pages\ListBirdTypes;
use App\Filament\Resources\BirdTypes\Pages\ViewBirdType;
use App\Filament\Resources\BirdTypes\Schemas\BirdTypeForm;
use App\Filament\Resources\BirdTypes\Schemas\BirdTypeInfolist;
use App\Filament\Resources\BirdTypes\Tables\BirdTypesTable;
use App\Models\BirdType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BirdTypeResource extends Resource
{
    protected static ?string $model = BirdType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Tipo de Ave';

    protected static ?string $pluralModelLabel = 'Tipos de Aves';

    protected static ?string $navigationLabel = 'Tipos de Aves';

    protected static string|UnitEnum|null $navigationGroup = 'Aves e Lotes';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->hasRole('admin');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return BirdTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BirdTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BirdTypesTable::configure($table);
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
            'index' => ListBirdTypes::route('/'),
            'create' => CreateBirdType::route('/create'),
            'view' => ViewBirdType::route('/{record}'),
            'edit' => EditBirdType::route('/{record}/edit'),
        ];
    }
}
