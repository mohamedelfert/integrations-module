<?php

namespace Modules\Integrations\Jobs\Google;

use Carbon\Carbon;

abstract class WatchGoogleResource
{
    protected $synchronizable;

    public function __construct($synchronizable)
    {
        $this->synchronizable = $synchronizable;
    }

    public function handle()
    {
        // Make a call to the Google API
        // to create a new Google Channel.
        $synchronization = $this->synchronizable->synchronization;

        try {
            $response = $this->getGoogleRequest(
                
                // Thanks to our previous refactoring we can now grab the
                // Google Calendar service directly from the synchronizable.
                $this->synchronizable->getGoogleService('Calendar'),
                
                // It uses the synchronization's data to create
                // a new \Google_Service_Calendar_Channel object.
                $synchronization->asGoogleChannel()
            );

            // We can now update our synchronization model
            // with the provided resource_id and expired_at.
            $synchronization->update([
                'resource_id' => $response->getResourceId(),
                'expired_at' => Carbon::createFromTimestampMs($response->getExpiration())
            ]);
        } catch (\Google_Service_Exception $e) {
            // If we reach an error at this point, it is likely that
            // webhook notifications are forbidden for this resource.
            // Instead we will sync it manually at regular interval.
        }
    }

    abstract public function getGoogleRequest($service, $channel);
}