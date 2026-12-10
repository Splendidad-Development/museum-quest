<?php

namespace App\Enums;

enum GameSessionStatus: string
{
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
