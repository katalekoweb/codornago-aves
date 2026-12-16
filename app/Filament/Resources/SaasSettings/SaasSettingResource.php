<?php

namespace App\Filament\Resources\SaasSettings;

use App\Filament\Resources\SaasSettings\Pages\CreateSaasSetting;
use App\Filament\Resources\SaasSettings\Pages\EditSaasSetting;
use App\Filament\Resources\SaasSettings\Pages\ListSaasSettings;
use App\Filament\Resources\SaasSettings\Pages\ViewSaasSetting;
use App\Filament\Resources\SaasSettings\Schemas\SaasSettingForm;
use App\Filament\Resources\SaasSettings\Schemas\SaasSettingInfolist;
use App\Filament\Resources\SaasSettings\Tables\SaasSettingsTable;
use App\Models\SaasSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SaasSettingResource extends Resource
{
    protected static ?string $model = SaasSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Administração';

    protected static ?string $modelLabel = 'Configuração do SaaS';

    protected static ?string $pluralModelLabel = 'Configurações do SaaS';

    protected static ?string $navigationLabel = 'Configurações SaaS';

    protected static ?string $recordTitleAttribute = 'site_name';

    private static function isAdmin(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canAccess(): bool
    {
        return self::isAdmin();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return self::isAdmin();
    }

    public static function canCreate(): bool
    {
        if (! self::isAdmin()) {
            return false;
        }

        // Garante apenas 1 registo no sistema
        return SaasSetting::query()->count() === 0;
    }

    public static function canEdit(Model $record): bool
    {
        return self::isAdmin();
    }

    public static function canView(Model $record): bool
    {
        return self::isAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    /**
     * Abre diretamente o registo único na edição quando clica no menu.
     */
    public static function getNavigationUrl(): string
    {
        $setting = SaasSetting::current();

        return static::getUrl('edit', ['record' => $setting]);
    }

    public static function form(Schema $schema): Schema
    {
        return SaasSettingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SaasSettingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SaasSettingsTable::configure($table);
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
            'index' => ListSaasSettings::route('/'),
            'create' => CreateSaasSetting::route('/create'),
            'view' => ViewSaasSetting::route('/{record}'),
            'edit' => EditSaasSetting::route('/{record}/edit'),
        ];
    }
}
