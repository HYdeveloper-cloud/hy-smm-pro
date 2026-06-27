<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class ProcessOrders extends Command
{
    protected $signature = 'orders:process';
    protected $description = 'Process pending SMM orders';

    public function handle()
    {
        $orders = Order::where('status', 'pending')->get();

        foreach ($orders as $order) {

            // TEMP LOGIC (we will upgrade to API later)
            $order->status = 'processing';
            $order->save();

            $this->info("Processing Order ID: " . $order->id);

            // simulate completion
            $order->status = 'completed';
            $order->save();
        }

        return Command::SUCCESS;
    }
}