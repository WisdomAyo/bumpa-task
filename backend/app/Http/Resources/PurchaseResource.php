<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'amount'           => $this->amount,
            'reference'        => $this->reference,
            'status'           => $this->status,
            'payment_provider' => $this->payment_provider,
            'created_at'       => $this->created_at->toISOString(),
        ];
    }
}
