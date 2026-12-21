<?php

declare(strict_types=1);

namespace App\Models\Document;

use App\Events\Document\Page\PageCreated;
use App\Events\Document\Page\PageDeleted;
use App\Events\Document\Page\PageUpdated;
use App\Models\BaseModel;
use Database\Factories\Document\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable as HasAudits;
use OwenIt\Auditing\Contracts\Auditable;

/**
 * @property string $body
 * @property string $name
 * @property int|null $next_id
 * @property Page|null $next
 * @property int $page_id
 * @property int|null $previous_id
 * @property Page|null $previous
 * @property string $slug
 *
 * @method static PageFactory factory(...$parameters)
 */
#[Hidden([Page::ATTRIBUTE_BODY])]
#[Table(Page::TABLE, Page::ATTRIBUTE_ID)]
class Page extends BaseModel implements Auditable
{
    use HasAudits;
    use HasFactory;

    final public const string TABLE = 'pages';

    final public const string ATTRIBUTE_BODY = 'body';

    final public const string ATTRIBUTE_ID = 'page_id';

    final public const string ATTRIBUTE_NAME = 'name';

    final public const string ATTRIBUTE_NEXT = 'next_id';

    final public const string ATTRIBUTE_PREVIOUS = 'previous_id';

    final public const string ATTRIBUTE_SLUG = 'slug';

    final public const string RELATION_NEXT = 'next';

    final public const string RELATION_PREVIOUS = 'previous';

    /**
     * The event map for the model.
     *
     * Allows for object-based events for native Eloquent events.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => PageCreated::class,
        'deleted' => PageDeleted::class,
        'updated' => PageUpdated::class,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        Page::ATTRIBUTE_BODY,
        Page::ATTRIBUTE_NAME,
        Page::ATTRIBUTE_NEXT,
        Page::ATTRIBUTE_PREVIOUS,
        Page::ATTRIBUTE_SLUG,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Page::ATTRIBUTE_BODY => 'string',
            Page::ATTRIBUTE_NAME => 'string',
            Page::ATTRIBUTE_NEXT => 'int',
            Page::ATTRIBUTE_PREVIOUS => 'int',
            Page::ATTRIBUTE_SLUG => 'string',
        ];
    }

    /**
     * Get the route key for the model.
     *
     * @noinspection PhpMissingParentCallCommonInspection
     */
    public function getRouteKeyName(): string
    {
        return Page::ATTRIBUTE_SLUG;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSubtitle(): string
    {
        return $this->slug;
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function next(): BelongsTo
    {
        return $this->belongsTo(Page::class, Page::ATTRIBUTE_NEXT);
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function previous(): BelongsTo
    {
        return $this->belongsTo(Page::class, Page::ATTRIBUTE_PREVIOUS);
    }
}
