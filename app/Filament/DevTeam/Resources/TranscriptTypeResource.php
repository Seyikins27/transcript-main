<?php

namespace App\Filament\DevTeam\Resources;

use App\Enums\AccessType;
use App\Enums\PaymentCategory;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages\CreateTranscriptType;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages\EditTranscriptType;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\Pages\ListTranscriptTypes;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\RelationManagers;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\RelationManagers\ApprovalProcessRelationManager;
use App\Filament\DevTeam\Resources\TranscriptTypeResource\RelationManagers\TranscriptPricesRelationManager;
use App\Models\Currency;
use App\Models\FeeType;
use App\Models\TranscriptType;
use App\Services\BucommsService;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;

class TranscriptTypeResource extends Resource
{
    protected static ?string $model = TranscriptType::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-list-bullet';
    protected static string | \UnitEnum | null $navigationGroup = 'Payment Settings';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('name')->required(),
                    Select::make('accessible_by')
                            ->options(AccessType::class),
                    // Select::make('payment_category')
                    //         ->searchable()
                    //         ->live()
                    //         ->label('Payment Category')
                    //         ->options(PaymentCategory::class)
                    //         ->required(),
                    // Select::make('currency_id')
                    //         ->searchable()
                    //         ->live()
                    //         ->label('Currency Type')
                    //         ->required()
                    //         ->options(function(callable $get){
                    //             if(!empty($get('payment_category')) && $get('payment_category')->value == PaymentCategory::Domestic->value){
                    //                return Currency::where([
                    //                             'active' => true,
                    //                             'code'   => 'NGN',
                    //                         ])->pluck('name', 'id');
                    //             }elseif(!empty($get('payment_category')) && $get('payment_category')->value == PaymentCategory::Foreign->value){
                    //                  return Currency::where([
                    //                             'active' => true,
                    //                             'code'   => 'USD',
                    //                         ])->pluck('name', 'id');
                    //             }
                                
                    //           }),
                    Textarea::make('description')->columnSpanFull(),
                     
                    TextInput::make('estimated_time')
                              ->label('Estimated Delivery Time')
                              ->numeric()
                              ->placeholder('example 4 5 10 ...')
                              ->prefix('Days'),
                    Select::make('bucomms_template_id')
                              ->label('BUCOMMS Workflow Template (Optional)')
                              ->searchable()
                              ->preload()
                              ->options(function (): array {
                                  try {
                                      $templates = app(BucommsService::class)->getTemplates();

                                      return collect($templates)
                                          ->filter(fn (array $t): bool => ! empty($t['id']) && ! empty($t['name']))
                                          ->mapWithKeys(fn (array $t): array => [$t['id'] => $t['name']])
                                          ->all();
                                  } catch (\Throwable) {
                                      return [];
                                  }
                              })
                              ->helperText('Link a BUCOMMS workflow/form template, or leave empty to route through Approval Process steps.'),
                    RichEditor::make('message_template')
                               ->columnSpanFull(),
                    Toggle::make('active'),
                ])->columnSpanFull()->columns(2)
               
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                           ->sortable()
                           ->searchable(),
                TextColumn::make('accessible_by')
                          ->badge()
                          ->searchable()
                          ->getStateUsing(function($record){
                               if($record->accessible_by == 1){
                                   return 'Graduates';
                               }elseif($record->accessible_by == 0){
                                   return 'Non Graduates';
                               }else{
                                   return 'Both';
                               }
                          }), 
                ToggleColumn::make('active'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ],position:RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // ApprovalProcessRelationManager::class,
            TranscriptPricesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTranscriptTypes::route('/'),
            'create' => CreateTranscriptType::route('/create'),
            'edit' => EditTranscriptType::route('/{record}/edit'),
        ];
    }
}
