<?php

namespace App\Filament\DevTeam\Resources\PaymentLogs;

use App\Filament\DevTeam\Resources\PaymentLogs\Pages\CreatePaymentLog;
use App\Filament\DevTeam\Resources\PaymentLogs\Pages\EditPaymentLog;
use App\Filament\DevTeam\Resources\PaymentLogs\Pages\ListPaymentLogs;
use App\Filament\DevTeam\Resources\PaymentLogs\Pages\ViewPaymentLog;
use App\Filament\DevTeam\Resources\PaymentLogs\Schemas\PaymentLogForm;
use App\Filament\DevTeam\Resources\PaymentLogs\Schemas\PaymentLogInfolist;
use App\Filament\DevTeam\Resources\PaymentLogs\Tables\PaymentLogsTable;
use App\Models\PaymentLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PaymentLogResource extends Resource
{
    protected static ?string $model = PaymentLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string | \UnitEnum | null $navigationGroup = 'Payment Settings';

    protected static ?string $recordTitleAttribute = 'amount';

    public static function canCreate(): bool
    {
         return false;
    }

    public static function canEdit(Model $record): bool
    {
         return false;
    }

    public static function canDelete(Model $record): bool
    {
         return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PaymentLogForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PaymentLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentLogsTable::configure($table);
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
            'index' => ListPaymentLogs::route('/'),
            'create' => CreatePaymentLog::route('/create'),
            'view' => ViewPaymentLog::route('/{record}'),
            'edit' => EditPaymentLog::route('/{record}/edit'),
        ];
    }
}
