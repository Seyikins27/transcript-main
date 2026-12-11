<?php

namespace App\Filament\Registry\Resources\ResponseTemplateResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Actions;
use App\Models\ResponseTemplate;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Registry\Resources\ResponseTemplateResource;

class ListResponseTemplates extends ListRecords
{
    protected static string $resource = ResponseTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
         $template = ResponseTemplate::query()->where('is_general',true)->orWhere('user_id',auth()->user()->id)->latest();
         return $template;
    }
}
