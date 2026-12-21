<?php

declare(strict_types=1);

namespace App\Events\Wiki\Theme;

use App\Events\Base\Wiki\WikiDeletedEvent;
use App\Models\Wiki\Theme;

/**
 * @extends WikiDeletedEvent<Theme>
 */
class ThemeDeleted extends WikiDeletedEvent {}
