<?php

namespace Codatsoft\CodatCars\Models\DBMapped;

use Codatsoft\Codatbase\Base\PBase;

class CColor implements PBase
{
    public int $id;

    /**
     * Resolved through color_translations for the current request locale.
     */
    public ?string $colorName = null;

    /** True for a row made from free text that an admin has not tidied yet; pickers never see those. */
    public bool $pendingReview = false;
    /** Where the row came from: null = the original catalogue, else the app or import that made it. */
    public ?string $source = null;

}
