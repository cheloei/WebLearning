<?php

namespace App\Listeners;

use App\Models\userEvents;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class handleNotfication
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
    public function handle(object $event): void
    {
        userEvents::create([
            'title' => $event->title,
            'text' => $event->text,
            'user_id' => $event->user,
            'system' => $event->system
        ]);
    }
}
