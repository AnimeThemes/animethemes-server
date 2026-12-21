<?php

declare(strict_types=1);

namespace App\Events\Document\Page;

use App\Events\Base\Document\DocumentDeletedEvent;
use App\Models\Document\Page;

/**
 * @extends DocumentDeletedEvent<Page>
 */
class PageDeleted extends DocumentDeletedEvent {}
