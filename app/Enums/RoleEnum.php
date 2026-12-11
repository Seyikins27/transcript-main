<?php

namespace App\Enums;

enum RoleEnum: int
{
    case DevTeam = 1;
    case Admin = 2;
    case Handler = 3;
    case Dispatcher = 4;
    case Unassigned = 0;
}
