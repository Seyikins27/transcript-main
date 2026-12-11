<?php

namespace App\Filament\Resources;

use App\Enums\RecordsOfficerType;
use App\Enums\RoleEnum;
use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\RelationManagers;
use App\GenderEnum;
use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Staffs';
    protected static string | \UnitEnum | null $navigationGroup = 'Users';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        $operation = $schema->getOperation();
        // dd($isCreate);
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('first_name')->disabledOn('edit'),
                    TextInput::make('last_name')->disabledOn('edit'),
                    TextInput::make('middle_name'),
                    TextInput::make('email')->disabledOn('edit'),
                    Select::make('gender')->options(["F"=>"Female","M"=>"Male"]),
                    Select::make('role')->label('Assign Role')->options(RoleEnum::class),
                    Select::make('records_officer_type')
                                ->label('Records Officer Profile')
                                ->options(RecordsOfficerType::class)
                                ->placeholder('None / Not Applicable')
                                ->searchable(),
                    TextInput::make('password')
                                ->same('password_confirmation')
                                ->password()
                                ->revealable()
                                ->maxLength(30)
                                ->required(fn($operation) => $operation === 'create')
                                ->dehydrateStateUsing(fn ($state,$record) => $state === null ? $record->password : Hash::make($state))
                                ->label('Password')->live(),
                    TextInput::make('password_confirmation')
                                ->password()
                                ->revealable()
                                ->dehydrated(false)
                                ->maxLength(30)
                                ->required()
                                ->label('Confirm Password')
                                ->autocomplete('password')
                                ->visible(fn(callable $get) => $get('password')),
                    Toggle::make('availability'),
                    Toggle::make('is_registrar')->label('Registrar (Verification & Final Approval)'),
                    Toggle::make('can_verify_requesters')->label('Designated Requester Verifier'),
                    Toggle::make('active')
                            ->visible(function(){
                                if(auth()->user()->role == RoleEnum::DevTeam->value){
                                   return true;
                                }
                            }),

                ])->columns(2)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')->searchable()->sortable(),
                TextColumn::make('last_name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('role')->label('Role Assgned')->searchable()
                           ->getStateUsing(function($record){
                               if($record->role == RoleEnum::DevTeam->value){
                                  return "DevTeam";
                               }elseif($record->role == RoleEnum::Admin->value){
                                  return "Admin";
                               }elseif($record->role == RoleEnum::Handler->value){
                                 return "Handler";
                               }elseif($record->role == RoleEnum::Dispatcher->value){
                                 return "Dispatcher";
                              }elseif($record->role == 0){
                                 return "Unassigned";
                             }
                           }),
                // ToggleColumn::make('is_registrar'),
                ToggleColumn::make('is_registrar')->label('Registrar'),
                ToggleColumn::make('can_verify_requesters')->label('Verifier'),
                TextColumn::make('records_officer_type')
                    ->label('Records Officer')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => RecordsOfficerType::tryFrom((string) $state)?->getLabel() ?? '—')
                    ->color(fn (?string $state) => match ($state) {
                        'undergraduate' => 'info',
                        'postgraduate' => 'warning',
                        'both' => 'success',
                        default => 'gray',
                    }),
                ToggleColumn::make('availability')->label('Set Availability')
            ])
            ->filters([
                SelectFilter::make('records_officer_type')
                    ->label('Records Officer Profile')
                    ->options(RecordsOfficerType::class),
            ])
            ->recordActions([
                EditAction::make(),
            ],position:RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(function(){
                        if(auth()->user()->role == RoleEnum::DevTeam->value){
                            return true;
                        }
                     }),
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
