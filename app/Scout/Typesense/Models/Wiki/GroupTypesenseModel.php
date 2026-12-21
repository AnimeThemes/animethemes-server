<?php

declare(strict_types=1);

namespace App\Scout\Typesense\Models\Wiki;

use App\Models\Wiki\Group;

class GroupTypesenseModel
{
    /**
     * @return array<string, mixed>
     */
    public static function toSearchableArray(Group $group): array
    {
        return [
            'id' => (string) $group->getKey(),
            'name' => $group->name,
            'created_at' => $group->created_at->timestamp,
        ];
    }
}
