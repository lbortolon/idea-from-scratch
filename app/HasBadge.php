<?php

declare(strict_types=1);

namespace App;

interface HasBadge
{
    public function label(): string;

    /**
     * @return 'success'|'warning'|null
     */
    public function variant(): ?string;
}
