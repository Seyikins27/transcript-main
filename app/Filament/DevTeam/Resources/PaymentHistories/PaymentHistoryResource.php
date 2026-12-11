<?php

namespace App\Filament\DevTeam\Resources\PaymentHistories;

use App\Filament\DevTeam\Resources\PaymentHistories\Pages\CreatePaymentHistory;
use App\Filament\DevTeam\Resources\PaymentHistories\Pages\EditPaymentHistory;
use App\Filament\DevTeam\Resources\PaymentHistories\Pages\ListPaymentHistories;
use App\Filament\DevTeam\Resources\PaymentHistories\Pages\ViewPaymentHistory;
use App\Filament\DevTeam\Resources\PaymentHistories\Schemas\PaymentHistoryForm;
use App\Filament\DevTeam\Resources\PaymentHistories\Schemas\PaymentHistoryInfolist;
use App\Filament\DevTeam\Resources\PaymentHistories\Tables\PaymentHistoriesTable;
use App\Models\PaymentHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PaymentHistoryResource extends Resource
{
    protected static ?string $model = PaymentHistory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;
    protected static string | \UnitEnum | null $navigationGroup = 'Payment Settings';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function canCreate():bool
    {
        return false;
    }

    public static function canEdit(Model $record):bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PaymentHistoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PaymentHistoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentHistoriesTable::configure($table);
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
            'index' => ListPaymentHistories::route('/'),
            'create' => CreatePaymentHistory::route('/create'),
            'view' => ViewPaymentHistory::route('/{record}'),
            'edit' => EditPaymentHistory::route('/{record}/edit'),
        ];
    }
}
