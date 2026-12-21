<?php

declare(strict_types=1);

namespace App\Events\Wiki\Group;

use App\Events\Base\Wiki\WikiDeletedEvent;
use App\Models\Wiki\Group;

/**
 * @extends WikiDeletedEvent<Group>
 */
class GroupDeleted extends WikiDeletedEvent {}
