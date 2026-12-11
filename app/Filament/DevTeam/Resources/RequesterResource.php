<?php

namespace App\Filament\DevTeam\Resources;

use App\Enums\RoleEnum;
use App\Filament\DevTeam\Resources\RequesterResource\Pages;
use App\Filament\DevTeam\Resources\RequesterResource\Pages\CreateRequester;
use App\Filament\DevTeam\Resources\RequesterResource\Pages\EditRequester;
use App\Filament\DevTeam\Resources\RequesterResource\Pages\ListRequesters;
use App\Filament\DevTeam\Resources\RequesterResource\RelationManagers;
use App\Models\Requester;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
use STS\FilamentImpersonate\Actions\Impersonate;

class RequesterResource extends Resource
{
    protected static ?string $model = Requester::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-group';
    protected static string | \UnitEnum | null $navigationGroup = 'Users';
    protected static ?int $navigationSort = 2;


    public static function form(Schema $schema): Schema
    {
        $operation = $schema->getOperation();
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('matric_number')->disabledOn('edit'),
                    TextInput::make('first_name')->disabledOn('edit'),
                    TextInput::make('last_name')->disabledOn('edit'),
                    TextInput::make('email')->disabledOn('edit'),
                    TextInput::make('phone')->disabledOn('edit'),
                    TextInput::make('current_address')->disabledOn('edit'),
                    Select::make('country_of_residence')
                           ->searchable()
                           ->preload()
                           ->relationship('residence','name')
                           ->disabledOn('edit'),
                    Select::make('country_of_origin')
                            ->searchable()
                            ->preload()
                            ->relationship('origin','name')
                            ->disabledOn('edit'),
                    Select::make('state_id')
                           ->searchable()
                           ->preload()
                           ->relationship('state','name')
                           ->disabledOn('edit'),
                    TextInput::make('password')
                                ->same('passwordConfirmation')
                                ->password()
                                ->revealable()
                                ->maxLength(30)
                                ->required(fn($operation) => $operation === 'create')
                                ->dehydrateStateUsing(fn ($state,$record) => $state === null ? $record->password : Hash::make($state))
                                ->label('Password')->live(),
                    TextInput::make('passwordConfirmation')
                                ->password()
                                ->revealable()
                                ->dehydrated(false)
                                ->maxLength(30)
                                ->required()
                                ->label('Confirm Password')
                                ->visible(fn(callable $get) => $get('password')),
                    Toggle::make('active'),
                ])->columns(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('matric_number')->searchable()->sortable(),
                TextColumn::make('first_name')->searchable()->sortable(),
                TextColumn::make('last_name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('phone')->sortable(),
                ToggleColumn::make('active'),
            ])
            ->filters([
                //
            ])
            ->recordActions([

                Impersonate::make('impersonate')
                ->guard('requester')
                //->redirectTo(route('filament.admin.resources.transcript-requests.index'))
                ->redirectTo(route('filament.requesters.pages.dashboard'))
                ->visible(fn() => auth()->user()->role == RoleEnum::DevTeam->value),
                EditAction::make(),

            ],position: RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => ListRequesters::route('/'),
            'create' => CreateRequester::route('/create'),
            'edit' => EditRequester::route('/{record}/edit'),
        ];
    }
}
