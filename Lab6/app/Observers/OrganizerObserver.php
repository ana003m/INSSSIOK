<?php

namespace App\Observers;

use App\Models\Organizer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class OrganizerObserver
{
    /**
     * Handle the Organizer "created" event.
     */
    public function creating(Organizer $organizer): void
    {
        Session::flash('success', "New organizer created: {$organizer->full_name}");
        Log::info("Organizer '{$organizer->full_name}' was created.");
    }

    /**
     * Handle the Organizer "updated" event.
     */
    public function updated(Organizer $organizer): void
    {
        //
        Log::info("Organizer '{$organizer->full_name}' was updated.", $organizer->getChanges());
    }

    /**
     * Handle the Organizer "deleted" event.
     */
    public function deleted(Organizer $organizer): void
    {
        //
        Log::warning("Organizer '{$organizer->full_name}' was deleted.");
    }

    /**
     * Handle the Organizer "restored" event.
     */
    public function restored(Organizer $organizer): void
    {
        //
    }

    /**
     * Handle the Organizer "force deleted" event.
     */
    public function forceDeleted(Organizer $organizer): void
    {
        //
    }
}
