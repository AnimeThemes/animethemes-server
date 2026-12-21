<?php

declare(strict_types=1);

namespace App\Actions\Http\Api;

use App\Contracts\Models\Nameable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @template TModel of \Illuminate\Database\Eloquent\Model
 */
class DestroyAction
{
    /**
     * @param  TModel  $model
     * @return TModel
     */
    public function destroy(Model $model): Model
    {
        $model->delete();

        // Scout will load relations to refresh related search indices.
        $model->unsetRelations();

        return $model;
    }

    /**
     * @param  TModel&Nameable  $model
     */
    public function delete(Model&Nameable $model): string
    {
        $message = Str::of(Str::headline(class_basename($model)))
            ->append(' \'')
            ->append($model->getName())
            ->append('\' was deleted.')
            ->__toString();

        $model->delete();

        return $message;
    }
}
