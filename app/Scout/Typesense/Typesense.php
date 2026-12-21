<?php

declare(strict_types=1);

namespace App\Scout\Typesense;

use App\Concerns\Actions\Http\Api\AggregatesFields;
use App\Concerns\Actions\Http\Api\ConstrainsEagerLoads;
use App\Enums\Http\Api\Paging\PaginationStrategy;
use App\Http\Api\Criteria\Paging\Criteria as PagingCriteria;
use App\Http\Api\Criteria\Sort\FieldCriteria;
use App\Http\Api\Query\Query;
use App\Http\Api\Schema\EloquentSchema;
use App\Http\Api\Scope\ScopeParser;
use App\Scout\Criteria;
use App\Scout\Search;
use Closure;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

class Typesense extends Search
{
    use AggregatesFields;
    use ConstrainsEagerLoads;

    public function __construct(protected Model $model, Criteria $criteria)
    {
        parent::__construct($criteria);
    }

    /**
     * Perform the search.
     */
    public function searchViaJSONAPI(
        Query $query,
        EloquentSchema $schema,
        PaginationStrategy $paginationStrategy
    ): Collection|Paginator {
        $model = $schema->model();

        /** @var \Laravel\Scout\Builder $builder */
        /** @phpstan-ignore-next-line */
        $builder = $model::search($this->criteria->getTerm())
            ->options(Config::get('scout.typesense.model-settings.'.$model::class.'.search-parameters', []));

        $builder->query(function (EloquentBuilder $builder) use ($query, $schema) {
            $this->withAggregates($builder, $query, $schema);

            $builder->with($this->constrainEagerLoads($query, $schema));
        });

        $scope = ScopeParser::parse($schema->type());
        foreach ($query->getFilterCriteria() as $filter) {
            foreach ($schema->filters() as $schemaFilter) {
                if ($filter->shouldFilter($schemaFilter, $scope)) {
                    $builder->where(
                        $schemaFilter->getColumn(),
                        $filter->getComparisonOperator()->value,
                        $schemaFilter->getFilterValues($filter->getFilterValues()),
                    );
                }
            }
        }

        foreach ($query->getSortCriteria() as $sort) {
            foreach ($schema->sorts() as $schemaSort) {
                if ($sort->shouldSort($schemaSort, $scope) && $sort instanceof FieldCriteria) {
                    $builder->orderBy($schemaSort->getColumn(), $sort->getDirection()->value);
                }
            }
        }

        $paginationCriteria = $query->getPagingCriteria($paginationStrategy);

        return $paginationCriteria instanceof PagingCriteria
            ? $builder->paginate($paginationCriteria->getResultSize())
            : $builder->get();
    }

    /**
     * @param  Closure(EloquentBuilder): void  $callback
     * @param  array<string, array{direction: string, isString: bool, relation: ?string}>  $sorts
     */
    public function search(?Closure $callback = null, int $perPage = 15, int $page = 1, array $sorts = []): LengthAwarePaginator
    {
        /** @phpstan-ignore-next-line */
        return $this->model::search($this->criteria->getTerm())
            ->options(Config::get('scout.typesense.model-settings.'.$this->model::class.'.search-parameters', []))
            ->query($callback)
            ->paginate($perPage, page: $page);
    }

    /**
     * Should the search be performed?
     */
    public function shouldSearch(): bool
    {
        return true;
    }
}
