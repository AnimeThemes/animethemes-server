<?php

declare(strict_types=1);

namespace App\Scout\Typesense\Models\Wiki;

use App\Models\Wiki\Anime;
use App\Models\Wiki\Series;

class SeriesTypesenseModel
{
    /**
     * @return array<string, mixed>
     */
    public static function toSearchableArray(Series $series): array
    {
        $series->loadMissing(Series::RELATION_ANIME_SYNONYMS);

        $anime = $series->anime->map(fn (Anime $anime): array => AnimeTypesenseModel::toSearchableArray($anime));

        return [
            'id' => (string) $series->getKey(),
            'title' => $series->name,
            'anime_title_english' => $anime->pluck('title_english')->filter(fn (?string $title): bool => $title !== null)->implode("\n"),
            'anime_title_native' => $anime->pluck('title_native')->filter(fn (?string $title): bool => $title !== null)->implode("\n"),
            'anime_synonyms' => $anime->pluck('synonyms')->implode("\n"),
            'created_at' => $series->created_at->timestamp,
        ];
    }
}
