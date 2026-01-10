<?php

namespace App\Observers;

use App\Models\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class EventObserver
{
    /**
     * Handle the Event "created" event.
     */
    public function created(Event $event): void
    {
        //
        Session::flash('success', "New event created: {$event->name}");
        Log::info("New event '{$event->name}' has been created.");
    }

    /**
     * Handle the Event "updated" event.
     */
    public function updated(Event $event): void
    {
        //
        Log::info("Event '{$event->name}' was updated.", $event->getChanges());
    }

    /**
     * Handle the Event "deleted" event.
     */
    public function deleted(Event $event): void
    {
        //
        Log::warning("Event '{$event->name}' has been cancelled.");
        Session::flash('success', "Event canceled: {$event->name}");

    }

    /**
     * Handle the Event "restored" event.
     */
    public function restored(Event $event): void
    {
        //
    }

    /**
     * Handle the Event "force deleted" event.
     */
    public function forceDeleted(Event $event): void
    {
        //
    }
}
