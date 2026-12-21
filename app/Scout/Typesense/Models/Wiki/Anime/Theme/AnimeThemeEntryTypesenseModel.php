<?php

declare(strict_types=1);

namespace App\Scout\Typesense\Models\Wiki\Anime\Theme;

use App\Models\Wiki\Anime;
use App\Models\Wiki\Anime\Theme\AnimeThemeEntry;
use App\Scout\Typesense\Models\Wiki\AnimeTypesenseModel;

class AnimeThemeEntryTypesenseModel
{
    /**
     * @return array<string, mixed>
     */
    public static function toSearchableArray(AnimeThemeEntry $entry): array
    {
        $entry->loadMissing([
            AnimeThemeEntry::RELATION_ANIME.'.'.Anime::RELATION_SYNONYMS,
            AnimeThemeEntry::RELATION_SONG,
        ]);

        $theme = $entry->animetheme;
        $anime = AnimeTypesenseModel::toSearchableArray($theme->anime);
        $version = 'v'.$entry->version;

        return [
            'id' => (string) $entry->getKey(),
            'version' => $version,
            'type_sequence_version' => $theme->type->localize().($theme->sequence ?? 1).$version,
            'song_title' => $theme->song?->title,
            'song_title_native' => $theme->song?->title_native,
            'anime_title' => $anime['title'],
            'anime_title_english' => $anime['title_english'],
            'anime_title_native' => $anime['title_native'],
            'anime_synonyms' => $anime['synonyms'],
            'created_at' => $entry->created_at->timestamp,
        ];
    }
}
