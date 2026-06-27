<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Arr;

class AutoOrderGenerator
{
    /**
     * Generate orders for all customers for the given service.
     */
    public function generateForService(Service $service): void
    {
        if ((int) $service->status !== 1) {
            return;
        }

        // snapshot values
        $snapshot = [
            'service_name' => $service->name,
            'service_category' => $service->category,
            'service_description' => $service->description,
            'service_rate' => $service->rate,
            'service_min' => $service->min,
            'service_max' => $service->max,
        ];

        $customers = User::query()
            ->whereHas('roles', fn($q) => $q->where('name', 'Customer'))
            ->get();

        foreach ($customers as $customer) {
            // Avoid duplicates: if customer already has a pending order for this service, skip.
            $exists = Order::query()
                ->where('user_id', $customer->id)
                ->where('service_id', $service->id)
                ->whereIn('status', ['pending', 'processing'])
                ->exists();

            if ($exists) {
                continue;
            }

            // For auto generation we need defaults.
            // We choose: quantity = service->min, link = empty placeholder (you can update later).
            $quantity = (int) ($service->min ?? 0);
            if ($quantity <= 0) {
                $quantity = 1;
            }

            $charge = round(((float) $service->rate) * $quantity / 1000, 2);

            Order::create(array_merge([
                'user_id' => $customer->id,
                'service_id' => $service->id,
                'link' => 'auto',
                'quantity' => $quantity,
                'charge' => $charge,
                'status' => 'pending',
                'api_order_id' => null,
            ], $snapshot));
        }
    }
}

