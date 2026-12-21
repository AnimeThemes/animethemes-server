<?php

declare(strict_types=1);

namespace App\Events\Wiki\Entry;

use App\Events\Base\Wiki\WikiDeletedEvent;
use App\Models\Wiki\Entry;

/**
 * @extends WikiDeletedEvent<Entry>
 */
class EntryDeleted extends WikiDeletedEvent {}
