<?php

declare(strict_types=1);

namespace App\Events\Wiki\Image;

use App\Events\Base\Wiki\WikiDeletedEvent;
use App\Models\Wiki\Image;

/**
 * @extends WikiDeletedEvent<Image>
 */
class ImageDeleted extends WikiDeletedEvent {}
