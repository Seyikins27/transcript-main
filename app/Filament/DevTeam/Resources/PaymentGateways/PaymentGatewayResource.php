<?php

namespace App\Filament\DevTeam\Resources\PaymentGateways;

use App\Filament\DevTeam\Resources\PaymentGateways\Pages\CreatePaymentGateway;
use App\Filament\DevTeam\Resources\PaymentGateways\Pages\EditPaymentGateway;
use App\Filament\DevTeam\Resources\PaymentGateways\Pages\ListPaymentGateways;
use App\Filament\DevTeam\Resources\PaymentGateways\Pages\ViewPaymentGateway;
use App\Filament\DevTeam\Resources\PaymentGateways\Schemas\PaymentGatewayForm;
use App\Filament\DevTeam\Resources\PaymentGateways\Schemas\PaymentGatewayInfolist;
use App\Filament\DevTeam\Resources\PaymentGateways\Tables\PaymentGatewaysTable;
use App\Models\PaymentGateway;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentGatewayResource extends Resource
{
    protected static ?string $model = PaymentGateway::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;
    protected static string | \UnitEnum | null $navigationGroup = 'Payment Settings';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PaymentGatewayForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PaymentGatewayInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentGatewaysTable::configure($table);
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
            'index' => ListPaymentGateways::route('/'),
            'create' => CreatePaymentGateway::route('/create'),
            'view' => ViewPaymentGateway::route('/{record}'),
            'edit' => EditPaymentGateway::route('/{record}/edit'),
        ];
    }
}
