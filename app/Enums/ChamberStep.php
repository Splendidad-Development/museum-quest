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

    public function label(): string
    {
        return match ($this) {
            self::Briefing => 'Meet the patient',
            self::BarrierCode => 'Barrier code',
            self::CarePlan => 'Care plan',
            self::Completed => 'Completed',
        };
    }
}
