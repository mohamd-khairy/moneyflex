<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Contracts\Listable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Shared query string handling for paginated listings: free-text search,
 * sorting and page size. Child classes add their own filters.
 */
abstract class IndexRequest extends FormRequest
{
    /**
     * Query string parameters that are normalised before validation.
     *
     * @var array<int, string>
     */
    private const NORMALISED = ['search', 'status', 'sort', 'direction'];

    /**
     * The model being listed, which carries the sorting and paging limits.
     *
     * @return class-string<Listable>
     */
    abstract protected function model(): string;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $model = $this->model();

        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'sort' => ['sometimes', 'nullable', Rule::in($model::SORTABLE)],
            'direction' => ['sometimes', 'nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:'.$model::MAX_PER_PAGE],
            'page' => ['sometimes', 'nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Descriptions and examples for the documentation.
     *
     * Defining this method is also what tells Scribe these are query string
     * parameters rather than a request body.
     *
     * @return array<string, array<string, mixed>>
     */
    public function queryParameters(): array
    {
        $model = $this->model();

        return [
            'search' => [
                'description' => 'Free-text search. LIKE wildcards are escaped, so "50%" looks for a literal percent sign.',
                'example' => 'no-example',
            ],
            'sort' => [
                'description' => 'Column to sort by. One of: '.implode(', ', $model::SORTABLE).'.',
                'example' => $model::DEFAULT_SORT,
            ],
            'direction' => [
                'description' => 'Sort direction.',
                'example' => 'desc',
            ],
            'per_page' => [
                'description' => 'Results per page, 1 to '.$model::MAX_PER_PAGE.'.',
                'example' => $model::DEFAULT_PER_PAGE,
            ],
            'page' => [
                'description' => 'Page number.',
                'example' => 1,
            ],
        ];
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $model = $this->model();

        return [
            'sort.in' => 'Results can only be sorted by: '.implode(', ', $model::SORTABLE).'.',
            'direction.in' => 'The direction must be asc or desc.',
        ];
    }

    /**
     * The term to match against the model's searchable columns.
     */
    public function searchTerm(): ?string
    {
        return $this->validated('search');
    }

    /**
     * The column to sort by. Guaranteed to be one of the model's SORTABLE columns.
     */
    public function sortColumn(): string
    {
        $model = $this->model();

        return $this->validated('sort') ?? $model::DEFAULT_SORT;
    }

    /**
     * The sort direction, "asc" or "desc".
     */
    public function sortDirection(): string
    {
        return $this->validated('direction') ?? 'desc';
    }

    /**
     * The page size, capped by the model's MAX_PER_PAGE.
     */
    public function perPage(): int
    {
        $model = $this->model();

        return (int) ($this->validated('per_page') ?? $model::DEFAULT_PER_PAGE);
    }

    /**
     * A cache key covering every parameter that changes the result set.
     *
     * Parameters the listing ignores are deliberately left out, so "?foo=bar"
     * reuses the same entry instead of filling the cache with duplicates.
     */
    public function cacheKey(string $prefix): string
    {
        return $prefix.':'.md5(serialize([
            'search' => $this->searchTerm(),
            'sort' => $this->sortColumn(),
            'direction' => $this->sortDirection(),
            'per_page' => $this->perPage(),
            'page' => max(1, (int) $this->query('page', 1)),
            'filters' => $this->cacheKeyFilters(),
        ]));
    }

    /**
     * Extra filters a child request adds to the cache key.
     *
     * @return array<string, mixed>
     */
    protected function cacheKeyFilters(): array
    {
        return [];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $normalised = [];

        foreach (self::NORMALISED as $key) {
            if (! is_string($value = $this->query($key))) {
                continue;
            }

            $value = trim($value);

            // "?status=" means "no filter" rather than an invalid enum value.
            $normalised[$key] = $value === '' ? null : $value;
        }

        // Filters are matched case-insensitively; the search term is passed through as typed.
        foreach (['status', 'sort', 'direction'] as $key) {
            if (isset($normalised[$key])) {
                $normalised[$key] = mb_strtolower($normalised[$key]);
            }
        }

        $this->merge($normalised);
    }
}
