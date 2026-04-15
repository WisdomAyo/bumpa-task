<?php

namespace App\Http\Controllers\Api;

use App\Domain\Loyalty\Actions\ProcessPurchaseAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequest;
use App\Http\Resources\PurchaseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    public function __construct(private readonly ProcessPurchaseAction $processPurchase) {}

    /**
     * Process a new purchase and trigger the loyalty pipeline.
     */
    public function store(PurchaseRequest $request): JsonResponse
    {
        $reference = $request->input('reference', Str::uuid()->toString());

        $purchase = $this->processPurchase->execute(
            user:      $request->user(),
            amount:    $request->float('amount'),
            reference: $reference,
        );

        return response()->json([
            'message'  => $purchase->isSuccessful()
                ? 'Purchase processed successfully.'
                : 'Purchase failed. Please try again.',
            'purchase' => new PurchaseResource($purchase),
        ], $purchase->isSuccessful() ? 201 : 422);
    }
}
