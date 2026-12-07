<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class SubscriptionService
{
    /**
     * @var list<string>
     */
    private array $sortable = ['service', 'topic', 'expired_at', 'created_at'];

    public function paginate(int $perPage, ?string $sort): LengthAwarePaginator
    {
        $query = Subscription::query();
        $this->applySort($query, $sort);

        return $query->paginate($perPage)->withQueryString()->setPath(url()->current());
    }

    public function find(string $id): Subscription
    {
        $this->assertUuid($id);

        return Subscription::query()->findOrFail($id);
    }

    public function create(array $attributes): Subscription
    {
        return Subscription::query()->create($attributes);
    }

    public function update(Subscription $subscription, array $attributes): Subscription
    {
        $subscription->fill($attributes);
        $subscription->save();

        return $subscription;
    }

    public function delete(Subscription $subscription): void
    {
        $subscription->delete();
    }

    private function applySort(Builder $query, ?string $sort): void
    {
        if ($sort === null || $sort === '') {
            $query->orderBy('service');

            return;
        }

        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        if (! in_array($column, $this->sortable, true)) {
            $query->orderBy('service');

            return;
        }

        $query->orderBy($column, $direction);
    }

    private function assertUuid(string $id): void
    {
        if (Str::isUuid($id)) {
            return;
        }

        throw (new ModelNotFoundException)->setModel(Subscription::class, [$id]);
    }
}
