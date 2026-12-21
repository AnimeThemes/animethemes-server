<?php

declare(strict_types=1);

namespace App\Scout\Typesense\Models\Wiki\Anime;

use App\Models\Wiki\Anime\AnimeTheme;
use App\Scout\Typesense\Models\Wiki\AnimeTypesenseModel;

class AnimeThemeTypesenseModel
{
    /**
     * @return array<string, mixed>
     */
    public static function toSearchableArray(AnimeTheme $theme): array
    {
        $theme->loadMissing([
            AnimeTheme::RELATION_SYNONYMS,
            AnimeTheme::RELATION_SONG,
        ]);

        $anime = AnimeTypesenseModel::toSearchableArray($theme->anime);

        return [
            'id' => (string) $theme->getKey(),
            'type' => $theme->type->value,
            'type_sequence' => $theme->type->localize().($theme->sequence ?? 1),
            'anime_title' => $anime['title'],
            'anime_title_english' => $anime['title_english'],
            'anime_title_native' => $anime['title_native'],
            'anime_synonyms' => $anime['synonyms'],
            'anime_year' => $anime['year'],
            'anime_season' => $anime['season'],
            'song_title' => $theme->song?->title,
            'song_title_native' => $theme->song?->title_native,
            'created_at' => $theme->created_at->timestamp,
        ];
    }
}
