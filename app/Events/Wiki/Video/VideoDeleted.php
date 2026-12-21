<?php

declare(strict_types=1);

namespace App\Events\Wiki\Video;

use App\Events\Base\Wiki\WikiDeletedEvent;
use App\Models\Wiki\Video;

/**
 * @extends WikiDeletedEvent<Video>
 */
class VideoDeleted extends WikiDeletedEvent {}
