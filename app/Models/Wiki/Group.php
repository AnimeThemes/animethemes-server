<?php

declare(strict_types=1);

namespace App\Models\Wiki;

use App\Events\Wiki\Group\GroupCreated;
use App\Events\Wiki\Group\GroupDeleted;
use App\Events\Wiki\Group\GroupUpdated;
use App\Models\BaseModel;
use Database\Factories\Wiki\GroupFactory;
use Deprecated;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Laravel\Scout\Searchable;
use OwenIt\Auditing\Auditable as HasAudits;
use OwenIt\Auditing\Contracts\Auditable;
use RuntimeException;

/**
 * @property Collection<int, Theme> $animethemes
 * @property int $group_id
 * @property string $name
 * @property string $slug
 * @property Collection<int, Theme> $themes
 *
 * @method static GroupFactory factory(...$parameters)
 */
#[Table(Group::TABLE, Group::ATTRIBUTE_ID)]
class Group extends BaseModel implements Auditable
{
    use HasAudits;
    use HasFactory;
    use Searchable;

    final public const string TABLE = 'groups';

    final public const string ATTRIBUTE_ID = 'group_id';

    final public const string ATTRIBUTE_NAME = 'name';

    final public const string ATTRIBUTE_SLUG = 'slug';

    final public const string RELATION_ANIME = 'animethemes.anime';

    final public const string RELATION_THEMES = 'animethemes';

    final public const string RELATION_VIDEOS = 'animethemes.animethemeentries.videos';

    /**
     * The event map for the model.
     *
     * Allows for object-based events for native Eloquent events.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => GroupCreated::class,
        'deleted' => GroupDeleted::class,
        'updated' => GroupUpdated::class,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        Group::ATTRIBUTE_NAME,
        Group::ATTRIBUTE_SLUG,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Group::ATTRIBUTE_NAME => 'string',
            Group::ATTRIBUTE_SLUG => 'string',
        ];
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return match ($driver = Config::get('scout.driver')) {
            'collection',
            'typesense' => $this->toTypesenseArray(),
            default => throw new RuntimeException("Unsupported {$driver} search driver configured."),
        };
    }

    /**
     * @return array<string, mixed>
     */
    protected function toTypesenseArray(): array
    {
        return [
            'id' => (string) $this->getKey(),
            'name' => $this->name,
            'created_at' => $this->created_at->timestamp,
        ];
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
     * @return HasMany<Theme, $this>
     */
    #[Deprecated('Use themes() instead. Required for JSON:API.')]
    public function animethemes(): HasMany
    {
        return $this->themes();
    }

    /**
     * @return HasMany<Theme, $this>
     */
    public function themes(): HasMany
    {
        return $this->hasMany(Theme::class, Theme::ATTRIBUTE_GROUP);
    }
}
