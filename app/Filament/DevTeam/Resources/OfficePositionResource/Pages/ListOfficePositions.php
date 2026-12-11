<?php

namespace App\Filament\DevTeam\Resources\OfficePositionResource\Pages;

use App\Filament\DevTeam\Resources\OfficePositionResource;
use App\Models\OfficePosition;
use App\Services\BucommsService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Throwable;

class ListOfficePositions extends ListRecords
{
    protected static string $resource = OfficePositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('Synchronise Office Positions')
                ->action(function (): void {
                    try {
                        $positions = app(BucommsService::class)->getOfficePositions();

                        if (empty($positions)) {
                            Notification::make()
                                ->title('No Office Positions Returned')
                                ->body('BUCOMMS returned an empty office positions directory.')
                                ->warning()
                                ->send();

                            return;
                        }

                        foreach ($positions as $res) {
                            if (empty($res['id'])) {
                                continue;
                            }

                            OfficePosition::updateOrCreate(
                                ['id' => $res['id']],
                                ['id' => $res['id'], 'title' => $res['name'] ?? $res['title'] ?? 'Office Position #' . $res['id']]
                            );
                        }

                        Notification::make()
                            ->title('Synchronized Successfully')
                            ->body(count($positions) . ' office position(s) synced from BUCOMMS.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Synchronization Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->color('secondary')
                ->icon('heroicon-o-arrow-path'),
        ];
    }
}
