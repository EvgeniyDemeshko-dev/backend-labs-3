<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriberRequest;
use App\Http\Requests\UpdateSubscriberRequest;
use App\Http\Resources\SubscriberResource;
use App\Services\SubscriberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SubscriberController extends Controller
{
    public function __construct(private readonly SubscriberService $subscribers) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $this->perPage($request);

        return SubscriberResource::collection(
            $this->subscribers->paginate($perPage, $request->query('sort'))
        );
    }

    public function store(StoreSubscriberRequest $request): JsonResponse
    {
        $subscriber = $this->subscribers->create($request->validated());

        return (new SubscriberResource($subscriber))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $subscriberId): SubscriberResource
    {
        return new SubscriberResource($this->subscribers->find($subscriberId));
    }

    public function update(UpdateSubscriberRequest $request, string $subscriberId): SubscriberResource
    {
        $subscriber = $this->subscribers->find($subscriberId);

        return new SubscriberResource(
            $this->subscribers->update($subscriber, $request->validated())
        );
    }

    public function destroy(string $subscriberId): Response
    {
        $this->subscribers->delete($this->subscribers->find($subscriberId));

        return response()->noContent();
    }

    private function perPage(Request $request): int
    {
        return min(max($request->integer('per_page', 10), 1), 100);
    }
}
