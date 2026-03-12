<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'total_price' => (float) $this->total_price,
            'discount_amount' => (float) ($this->discount_amount ?? 0),
            'promo_code' => $this->promo_code,
            'status' => $this->status,
            'xendit_invoice_id' => $this->xendit_invoice_id,
            'xendit_payment_url' => $this->xendit_payment_url,
            'order_items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'created_at' => $this->created_at,
        ];
    }
}
