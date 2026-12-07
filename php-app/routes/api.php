<?php

use App\Http\Controllers\Api\SubscriberController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('subscribers', SubscriberController::class)->parameters([
    'subscribers' => 'subscriberId',
]);

Route::apiResource('subscriptions', SubscriptionController::class)->parameters([
    'subscriptions' => 'subscriptionId',
]);
