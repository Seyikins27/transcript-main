<?php

namespace App\Filament\DevTeam\Resources\TranscriptFeePayments;

use App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages\CreateTranscriptFeePayment;
use App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages\EditTranscriptFeePayment;
use App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages\ListTranscriptFeePayments;
use App\Filament\DevTeam\Resources\TranscriptFeePayments\Pages\ViewTranscriptFeePayment;
use App\Filament\DevTeam\Resources\TranscriptFeePayments\Schemas\TranscriptFeePaymentForm;
use App\Filament\DevTeam\Resources\TranscriptFeePayments\Schemas\TranscriptFeePaymentInfolist;
use App\Filament\DevTeam\Resources\TranscriptFeePayments\Tables\TranscriptFeePaymentsTable;
use App\Models\TranscriptFeePayment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TranscriptFeePaymentResource extends Resource
{
    protected static ?string $model = TranscriptFeePayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;
    protected static string | \UnitEnum | null $navigationGroup = 'Payment Settings';

    protected static ?string $recordTitleAttribute = 'reference';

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
        return TranscriptFeePaymentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TranscriptFeePaymentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TranscriptFeePaymentsTable::configure($table);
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
            'index' => ListTranscriptFeePayments::route('/'),
            'create' => CreateTranscriptFeePayment::route('/create'),
            'view' => ViewTranscriptFeePayment::route('/{record}'),
            'edit' => EditTranscriptFeePayment::route('/{record}/edit'),
        ];
    }
}
