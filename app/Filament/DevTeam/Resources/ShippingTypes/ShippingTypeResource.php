<?php

namespace App\Filament\DevTeam\Resources\ShippingTypes;

use App\Filament\DevTeam\Resources\ShippingTypes\Pages\CreateShippingType;
use App\Filament\DevTeam\Resources\ShippingTypes\Pages\EditShippingType;
use App\Filament\DevTeam\Resources\ShippingTypes\Pages\ListShippingTypes;
use App\Filament\DevTeam\Resources\ShippingTypes\Pages\ViewShippingType;
use App\Filament\DevTeam\Resources\ShippingTypes\Schemas\ShippingTypeForm;
use App\Filament\DevTeam\Resources\ShippingTypes\Schemas\ShippingTypeInfolist;
use App\Filament\DevTeam\Resources\ShippingTypes\Tables\ShippingTypesTable;
use App\Models\ShippingType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ShippingTypeResource extends Resource
{
    protected static ?string $model = ShippingType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;
    protected static string | \UnitEnum | null $navigationGroup = 'Courier Settings';
    protected static ?string $recordTitleAttribute = 'name';

    public static function canEdit(Model $record):bool
    {
        return false;
    }

    public static function canCreate():bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ShippingTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ShippingTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShippingTypesTable::configure($table);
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
            'index' => ListShippingTypes::route('/'),
            'create' => CreateShippingType::route('/create'),
            'view' => ViewShippingType::route('/{record}'),
            'edit' => EditShippingType::route('/{record}/edit'),
        ];
    }
}
