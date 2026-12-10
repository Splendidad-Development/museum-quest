<?php

namespace App\Enums;

/**
 * The screen a player is on inside a single chamber of a game session.
 */
enum ChamberStep: string
{
    case Briefing = 'briefing';
    case BarrierCode = 'barrier_code';
    case CarePlan = 'care_plan';
    case Completed = 'completed';
}
