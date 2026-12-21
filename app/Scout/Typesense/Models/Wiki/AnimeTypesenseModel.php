<?php

declare(strict_types=1);

namespace App\Scout\Typesense\Models\Wiki;

use App\Enums\Models\Wiki\SynonymType;
use App\Models\Wiki\Anime;
use App\Models\Wiki\Synonym;

class AnimeTypesenseModel
{
    /**
     * @return array<string, mixed>
     */
    public static function toSearchableArray(Anime $anime): array
    {
        $anime->loadMissing(Anime::RELATION_SYNONYMS);

        $english = $anime->synonyms->first(fn (Synonym $synonym): bool => $synonym->type === SynonymType::ENGLISH);
        $native = $anime->synonyms->first(fn (Synonym $synonym): bool => $synonym->type === SynonymType::NATIVE);

        return [
            'id' => (string) $anime->getKey(),
            'title' => $anime->name,
            'title_english' => $english?->text,
            'title_native' => $native?->text,
            'format' => $anime->format?->value,
            'season' => $anime->season?->value,
            'year' => $anime->year,
            'created_at' => $anime->created_at->timestamp,
            'synonyms' => $anime->synonyms
                ->reject(fn (Synonym $synonym): bool => $synonym->is($english) || $synonym->is($native))
                ->map(fn (Synonym $synonym): string => $synonym->text)
                ->implode("\n"),
        ];
    }
}
