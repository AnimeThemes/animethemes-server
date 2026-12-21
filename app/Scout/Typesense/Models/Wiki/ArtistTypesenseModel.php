<?php

declare(strict_types=1);

namespace App\Scout\Typesense\Models\Wiki;

use App\Enums\Models\Wiki\SynonymType;
use App\Models\Wiki\Artist;
use App\Models\Wiki\Song\Performance;
use App\Models\Wiki\Synonym;

class ArtistTypesenseModel
{
    /**
     * @return array<string, mixed>
     */
    public static function toSearchableArray(Artist $artist): array
    {
        $artist->loadMissing([
            Artist::RELATION_PERFORMANCES,
            Artist::RELATION_MEMBER_PERFORMANCES,
            Artist::RELATION_SYNONYMS,
        ]);

        $native = $artist->synonyms->first(fn (Synonym $synonym): bool => $synonym->type === SynonymType::NATIVE);

        $synonyms = $artist->synonyms
            ->reject(fn (Synonym $synonym): bool => $synonym->is($native))
            ->map(fn (Synonym $synonym): string => $synonym->text);

        $nameNative = $native?->text === $artist->name ? null : $native?->text;

        return [
            'id' => (string) $artist->getKey(),
            'name' => $artist->name,
            'name_native' => $nameNative,
            'created_at' => $artist->created_at->timestamp,
            'as' => $artist->performances->map(fn (Performance $performance): ?string => $performance->as)
                ->toBase()
                ->concat($artist->memberPerformances->map(fn (Performance $performance): ?string => $performance->member_as))
                ->filter(fn (?string $as): bool => $as !== null)
                ->implode("\n"),
            'synonyms' => $synonyms->implode("\n"),
            'search_text' => collect([$artist->name, $synonyms->implode(''), $nameNative])
                ->filter(fn (?string $text): bool => $text !== null)
                ->implode(' '),
        ];
    }
}
