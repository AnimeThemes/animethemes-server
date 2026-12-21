<?php

declare(strict_types=1);

namespace App\Events\Wiki\Image;

use App\Events\Base\Wiki\WikiDeletedEvent;
use App\Models\Wiki\Image;

/**
 * @extends WikiDeletedEvent<Image>
 */
class ImageDeleted extends WikiDeletedEvent
{
    protected function getDiscordMessageDescription(): string
    {
        return "Image '**{$this->getModel()->getName()}**' has been deleted for {$this->privateLabel($this->getModel()->imageable)} '**{$this->getModel()->imageable->getName()}**'.";
    }
}
