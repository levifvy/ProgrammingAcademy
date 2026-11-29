<?php

namespace App\Http\Controllers;

use App\Services\StripeWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function __construct(
        private readonly StripeWebhookService $webhooks
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature', '');

        try {
            $event = $this->webhooks->processSignedPayload($payload, $sigHeader);

            return response()->json([
                'received' => true,
                'event_id' => $event->stripe_event_id,
                'type' => $event->type,
            ]);
        } catch (SignatureVerificationException|\UnexpectedValueException $e) {
            return response()->json([
                'error' => 'Invalid Stripe signature',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
