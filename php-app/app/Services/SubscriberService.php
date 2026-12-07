<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

class SubscriberService
{
    /**
     * @var list<string>
     */
    private array $sortable = ['name', 'email', 'created_at'];

    public function paginate(int $perPage, ?string $sort): LengthAwarePaginator
    {
        $query = Subscriber::query()->with('subscriptions');
        $this->applySort($query, $sort);

        return $query->paginate($perPage)->withQueryString()->setPath(url()->current());
    }

    public function find(string $id): Subscriber
    {
        $this->assertUuid($id, Subscriber::class);

        return Subscriber::query()->with('subscriptions')->findOrFail($id);
    }

    public function create(array $attributes): Subscriber
    {
        $subscriber = Subscriber::query()->create($attributes);

        return $subscriber->load('subscriptions');
    }

    public function update(Subscriber $subscriber, array $attributes): Subscriber
    {
        $subscriber->fill($attributes);
        $subscriber->save();

        return $subscriber->load('subscriptions');
    }

    public function delete(Subscriber $subscriber): void
    {
        $subscriber->delete();
    }

    private function applySort(Builder $query, ?string $sort): void
    {
        if ($sort === null || $sort === '') {
            $query->orderBy('name');

            return;
        }

        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        if (! in_array($column, $this->sortable, true)) {
            $query->orderBy('name');

            return;
        }

        $query->orderBy($column, $direction);
    }

    private function assertUuid(string $id, string $model): void
    {
        if (Str::isUuid($id)) {
            return;
        }

        throw (new ModelNotFoundException)->setModel($model, [$id]);
    }
}
