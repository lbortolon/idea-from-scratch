<?php

declare(strict_types=1);

namespace App;

interface HasBadge
{
    public function label(): string;

    /**
     * @return 'primary'|'success'|'warning'|'danger'
     */
    public function variant(): string;
}
