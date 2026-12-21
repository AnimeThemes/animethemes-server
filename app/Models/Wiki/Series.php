<?php

declare(strict_types=1);

namespace App\Models\Wiki;

use App\Events\Wiki\Series\SeriesCreated;
use App\Events\Wiki\Series\SeriesDeleted;
use App\Events\Wiki\Series\SeriesUpdated;
use App\Http\Resources\Pivot\Wiki\Resource\AnimeSeriesJsonResource;
use App\Models\BaseModel;
use App\Pivots\Wiki\AnimeSeries;
use Database\Factories\Wiki\SeriesFactory;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Laravel\Scout\Searchable;
use OwenIt\Auditing\Auditable as HasAudits;
use OwenIt\Auditing\Contracts\Auditable;
use RuntimeException;

/**
 * @property Collection<int, Anime> $anime
 * @property int $series_id
 * @property string $slug
 * @property string $title
 *
 * @method static SeriesFactory factory(...$parameters)
 */
#[Table(Series::TABLE, Series::ATTRIBUTE_ID)]
class Series extends BaseModel implements Auditable
{
    use HasAudits;
    use HasFactory;
    use Searchable;

    final public const string TABLE = 'series';

    final public const string ATTRIBUTE_ID = 'series_id';

    final public const string ATTRIBUTE_SLUG = 'slug';

    final public const string ATTRIBUTE_TITLE = 'title';

    final public const string RELATION_ANIME = 'anime';

    final public const string RELATION_ANIME_SYNONYMS = 'anime.synonyms';

    /**
     * The event map for the model.
     *
     * Allows for object-based events for native Eloquent events.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => SeriesCreated::class,
        'deleted' => SeriesDeleted::class,
        'updated' => SeriesUpdated::class,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        Series::ATTRIBUTE_SLUG,
        Series::ATTRIBUTE_TITLE,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            Series::ATTRIBUTE_SLUG => 'string',
            Series::ATTRIBUTE_TITLE => 'string',
        ];
    }

    /**
     * Modify the query used to retrieve models when making all of the models searchable.
     */
    protected function makeAllSearchableUsing(Builder $query): Builder
    {
        return $query->with(Series::RELATION_ANIME_SYNONYMS);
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
        $this->loadMissing(Series::RELATION_ANIME_SYNONYMS);

        return [
            'id' => (string) $this->getKey(),
            'title' => $this->title,
            'anime_title_english' => $this->anime->pluck(Anime::ATTRIBUTE_TITLE_ENGLISH)->filter(fn (?string $title): bool => $title !== null)->implode("\n"),
            'anime_title_native' => $this->anime->pluck(Anime::ATTRIBUTE_TITLE_NATIVE)->filter(fn (?string $title): bool => $title !== null)->implode("\n"),
            'anime_synonyms' => $this->anime
                ->map(fn (Anime $anime): string => $anime->synonyms->map(fn (Synonym $synonym): string => $synonym->text)->implode("\n"))
                ->implode("\n"),
            'created_at' => $this->created_at->timestamp,
        ];
    }

    /**
     * Get the route key for the model.
     *
     * @noinspection PhpMissingParentCallCommonInspection
     */
    public function getRouteKeyName(): string
    {
        return Series::ATTRIBUTE_SLUG;
    }

    public function getName(): string
    {
        return $this->title;
    }

    public function getSubtitle(): string
    {
        return $this->slug;
    }

    /**
     * @return BelongsToMany<Anime, $this, AnimeSeries>
     */
    public function anime(): BelongsToMany
    {
        return $this->belongsToMany(Anime::class, AnimeSeries::TABLE, AnimeSeries::ATTRIBUTE_SERIES, AnimeSeries::ATTRIBUTE_ANIME)
            ->using(AnimeSeries::class)
            ->as(AnimeSeriesJsonResource::$wrap)
            ->withPivot([AnimeSeries::ATTRIBUTE_ID])
            ->withTimestamps();
    }
}
