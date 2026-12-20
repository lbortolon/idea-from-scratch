<?php

declare(strict_types=1);

namespace App;

enum IdeaStatus: string implements HasBadge
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::COMPLETED => 'Completed',
        };
    }

    public function uiKitBadgeClasses(): string
    {
        return match ($this) {
            self::PENDING => 'uk-label uk-label-warning',
            self::IN_PROGRESS => 'uk-label',
            self::COMPLETED => 'uk-label uk-label-success',
        };
    }
}
