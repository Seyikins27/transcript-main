<?php

namespace App\Filament\Requesters\Widgets;

use Filament\Widgets\Widget;

class ProfileInfo extends Widget
{
    protected string $view = 'filament.requesters.widgets.profile-info';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -2;
}
