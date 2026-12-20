<?php

declare(strict_types=1);

namespace App;

interface HasBadge
{
    public function label(): string;

    public function uiKitBadgeClasses(): string;
}
