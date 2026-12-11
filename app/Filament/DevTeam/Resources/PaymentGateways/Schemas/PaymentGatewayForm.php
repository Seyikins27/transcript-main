<?php

namespace App\Filament\DevTeam\Resources\PaymentGateways\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\File as FilePath;

class PaymentGatewayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                        TextInput::make('name')->required(),
                        Select::make('class_name')
                                ->required()
                                ->options(function(){
                                    $path = app_path('Services/Payments');
                                    return collect(FilePath::files($path))
                                        ->mapWithKeys(function ($file) {
                                            $class = 'App\\Services\\Payments\\' . $file->getFilenameWithoutExtension();

                                            return [
                                                $class => class_basename($class), // key = stored value, value = displayed text
                                            ];
                                        })
                                        ->toArray();
                                })
                                ->native(false),
                        TextInput::make('code')->required(),
                        Textarea::make('api_key'),
                        Textarea::make('api_secret'),
                        Textarea::make('test_api_url'),
                        Textarea::make('live_api_url'),
                        Textarea::make('ref_prefix'),
                        FileUpload::make('logo')
                                   ->label('Provider Logo')
                                   ->required()
                                   ->directory('courier-images')
                                   ->image()
                                   ->disk(fn () => portal_storage_disk()),
                        Toggle::make('test_mode'),
                        Toggle::make('active'),
                ])->columnSpanFull()->columns(2),
            ]);
    }
}
