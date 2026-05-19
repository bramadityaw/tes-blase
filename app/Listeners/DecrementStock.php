<?php

namespace App\Listeners;

use App\Events\RequestApproved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class DecrementStock
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(RequestApproved $event): void
    {
        $request = $event->request;
        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                $asset = $item->asset;
                $asset->removeStock($item->amount, $item->unit_id);
            }
        });
    }
}
