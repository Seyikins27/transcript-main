<?php

namespace App\Filament\Resources;

use App\Enums\DegreeType;
use App\Enums\VerificationStatus;
use App\Filament\Resources\RequesterVerificationResource\Pages\ListRequesterVerifications;
use App\Filament\Resources\RequesterVerificationResource\Pages\ViewRequesterVerification;
use App\Models\Requester;
use App\Services\RequesterVerificationService;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RequesterVerificationResource extends Resource
{
    protected static ?string $model = Requester::class;

    protected static ?string $slug = 'requester-verifications';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Requester Verifications';

    protected static ?string $modelLabel = 'Requester Verification';

    protected static ?string $pluralModelLabel = 'Requester Verifications';

    protected static string | \UnitEnum | null $navigationGroup = 'Users';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->canVerifyRequesters();
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Requester::where('verification_status', VerificationStatus::Pending->value)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Verification Status')
                    ->schema([
                        TextEntry::make('verification_status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (?string $state) => VerificationStatus::tryFrom($state ?? 'pending')?->getLabel() ?? 'Pending Verification')
                            ->color(fn (?string $state) => VerificationStatus::tryFrom($state ?? 'pending')?->badgeColor() ?? 'warning'),
                        TextEntry::make('student_category')
                            ->label('Applicant Category')
                            ->badge()
                            ->color(fn (Requester $record) => $record->school?->graduation_status ? 'info' : 'primary')
                            ->getStateUsing(fn (Requester $record) => $record->studentTypeLabel()),
                        TextEntry::make('verifier.name')
                            ->label('Verified / Reviewed By')
                            ->placeholder('Not yet reviewed'),
                        TextEntry::make('verified_at')
                            ->label('Reviewed At')
                            ->dateTime()
                            ->placeholder('Pending review'),
                        TextEntry::make('verification_notes')
                            ->label('Registrar Remarks')
                            ->placeholder('No remarks')
                            ->columnSpanFull(),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),

                Section::make('Basic Personal Details')
                    ->schema([
                        TextEntry::make('matric_number')->label('Matriculation Number')->copyable(),
                        TextEntry::make('first_name')->label('First Name'),
                        TextEntry::make('last_name')->label('Last Name'),
                        TextEntry::make('middle_name')->label('Middle Name')->placeholder('—'),
                        TextEntry::make('date_of_birth')->label('Date of Birth')->date('d M, Y')->placeholder('Not provided'),
                        TextEntry::make('email')->label('Email Address')->copyable(),
                        TextEntry::make('phone')->label('Phone Number')->placeholder('Not provided'),
                        TextEntry::make('origin.name')->label('Country of Origin')->placeholder('—'),
                        TextEntry::make('state.name')->label('State of Origin')->placeholder('—'),
                        TextEntry::make('residence.name')->label('Country of Residence')->placeholder('—'),
                        TextEntry::make('current_address')->label('Current Address')->columnSpanFull()->placeholder('—'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Academic Degrees Within University')
                    ->schema([
                        RepeatableEntry::make('schoolDetails')
                            ->label('')
                            ->schema([
                                TextEntry::make('degree_type')
                                    ->label('Degree Type')
                                    ->badge()
                                    ->formatStateUsing(fn (?string $state) => DegreeType::tryFrom((string) $state)?->getLabel() ?? 'Undergraduate')
                                    ->color(fn (?string $state) => $state === DegreeType::Postgraduate->value ? 'warning' : 'info'),
                                TextEntry::make('matric_number')
                                    ->label('Matric No.')
                                    ->placeholder('Primary Matric'),
                                TextEntry::make('graduation_status')
                                    ->label('Academic Status')
                                    ->badge()
                                    ->formatStateUsing(fn ($state) => $state ? 'Alumni (Graduated)' : 'Current Student')
                                    ->color(fn ($state) => $state ? 'success' : 'info'),
                                TextEntry::make('departmentRecord.name')
                                    ->label('Department')
                                    ->placeholder('—'),
                                TextEntry::make('program.name')
                                    ->label('Academic Program')
                                    ->placeholder('Not specified'),
                                TextEntry::make('graduation_year')
                                    ->label('Year of Graduation')
                                    ->placeholder('In Progress'),
                                TextEntry::make('verification_status')
                                    ->label('Degree Verification')
                                    ->badge()
                                    ->formatStateUsing(fn (?string $state) => VerificationStatus::tryFrom($state ?? 'pending')?->getLabel() ?? 'Pending')
                                    ->color(fn (?string $state) => VerificationStatus::tryFrom($state ?? 'pending')?->badgeColor() ?? 'warning'),
                            ])
                            ->columns(4)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Current Career Details')
                    ->schema([
                        TextEntry::make('professional.profession_category.name')
                            ->label('Career Category')
                            ->placeholder('Not specified'),
                        TextEntry::make('professional.profession.name')
                            ->label('Current Career / Profession')
                            ->placeholder('Not specified'),
                        TextEntry::make('professional.designation')
                            ->label('Designation / Role')
                            ->placeholder('—'),
                        TextEntry::make('professional.office_address')
                            ->label('Organization / Office Address')
                            ->placeholder('—'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['school.program', 'professional.profession_category', 'professional.profession']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('matric_number')
                    ->label('Matric No.')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Applicant Name')
                    ->searchable(['first_name', 'last_name', 'middle_name'])
                    ->getStateUsing(fn (Requester $record) => trim("{$record->first_name} {$record->middle_name} {$record->last_name}")),
                TextColumn::make('student_category')
                    ->label('Category')
                    ->badge()
                    ->getStateUsing(fn (Requester $record) => $record->studentTypeLabel())
                    ->color(fn (Requester $record) => $record->school?->graduation_status ? 'info' : 'primary'),
                TextColumn::make('school.degree_type')
                    ->label('Degree Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => DegreeType::tryFrom((string) $state)?->getLabel() ?? 'Undergraduate')
                    ->color(fn (?string $state) => $state === DegreeType::Postgraduate->value ? 'warning' : 'info'),
                TextColumn::make('schoolDetails_count')
                    ->label('Degrees')
                    ->counts('schoolDetails')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('school.program.name')
                    ->label('Program')
                    ->limit(28)
                    ->placeholder('—'),
                TextColumn::make('school.graduation_year')
                    ->label('Grad. Year')
                    ->placeholder('Current'),
                TextColumn::make('professional.profession_category.name')
                    ->label('Career Category')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('professional.profession.name')
                    ->label('Current Career')
                    ->placeholder('—'),
                TextColumn::make('verification_status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => VerificationStatus::tryFrom($state ?? 'pending')?->getLabel() ?? 'Pending Verification')
                    ->color(fn (?string $state) => VerificationStatus::tryFrom($state ?? 'pending')?->badgeColor() ?? 'warning'),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->date('d M, Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('verification_status')
                    ->label('Verification Status')
                    ->options(VerificationStatus::class),
                SelectFilter::make('degree_type')
                    ->label('Degree Type')
                    ->options(DegreeType::class)
                    ->query(function (Builder $query, array $data) {
                        if (! empty($data['value'])) {
                            $query->whereHas('schoolDetails', fn (Builder $q) => $q->where('degree_type', $data['value']));
                        }
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('Review'),
                Action::make('verify')
                    ->label('Verify')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verify Bonafide Academic Record')
                    ->modalDescription(fn (Requester $record) => "Confirm that {$record->first_name} {$record->last_name} ({$record->matric_number}) has a bonafide record as a {$record->studentTypeLabel()} and send a confirmation notification.")
                    ->schema([
                        Textarea::make('verification_notes')
                            ->label('Verification Remarks (Optional)')
                            ->placeholder('e.g., Confirmed against Senate/UMIS graduation list.'),
                    ])
                    ->visible(fn (Requester $record) => ! $record->isVerified())
                    ->action(function (Requester $record, array $data) {
                        RequesterVerificationService::verify($record, auth()->user(), $data['verification_notes'] ?? null);

                        Notification::make()
                            ->title('Requester Verified')
                            ->body("{$record->first_name} {$record->last_name} has been verified and notified.")
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->modalHeading('Reject / Request Record Correction')
                    ->schema([
                        Textarea::make('verification_notes')
                            ->label('Reason for Rejection / Correction Needed')
                            ->required()
                            ->placeholder('Specify which academic or personal details could not be matched.'),
                    ])
                    ->visible(fn (Requester $record) => $record->verification_status !== VerificationStatus::Rejected->value)
                    ->action(function (Requester $record, array $data) {
                        RequesterVerificationService::reject($record, auth()->user(), $data['verification_notes']);

                        Notification::make()
                            ->title('Verification Rejected')
                            ->body('The requester has been notified to update their record.')
                            ->warning()
                            ->send();
                    }),
            ], position: RecordActionsPosition::BeforeColumns);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRequesterVerifications::route('/'),
            'view' => ViewRequesterVerification::route('/{record}'),
        ];
    }
}
