<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SubscriptionController extends Controller
{
    public function __construct(private readonly SubscriptionService $subscriptions) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max($request->integer('per_page', 10), 1), 100);

        return SubscriptionResource::collection(
            $this->subscriptions->paginate($perPage, $request->query('sort'))
        );
    }

    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        $subscription = $this->subscriptions->create($request->validated());

        return (new SubscriptionResource($subscription))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $subscriptionId): SubscriptionResource
    {
        return new SubscriptionResource($this->subscriptions->find($subscriptionId));
    }

    public function update(UpdateSubscriptionRequest $request, string $subscriptionId): SubscriptionResource
    {
        $subscription = $this->subscriptions->find($subscriptionId);

        return new SubscriptionResource(
            $this->subscriptions->update($subscription, $request->validated())
        );
    }

    public function destroy(string $subscriptionId): Response
    {
        $this->subscriptions->delete($this->subscriptions->find($subscriptionId));

        return response()->noContent();
    }
}
