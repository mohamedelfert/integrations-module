<?php

namespace Modules\Integrations\Jobs\Google;

abstract class SynchronizeGoogleResource
{
    protected $synchronizable;
    protected $synchronization;
    public function __construct($synchronizable)
    {
        $this->synchronizable = $synchronizable;
        $this->synchronization = $synchronizable->synchronization;
    }
    public function handle()
    {
        // Start with an empty page token.
        $pageToken = null;
        // Get the last syncToken from the synchronization model (initially null).
        $syncToken = $this->synchronization->token;
        // Delegate service instantiation to the sub class.
        $service = $this->synchronizable->getGoogleService('Calendar');
        // $service = $this->getGoogleService();
        do {
            // Ask the sub class to perform an API call with this pageToken (initially null).
            // Provide both tokens to the requests.
            $tokens = compact('pageToken', 'syncToken');
            // If we try to request data using a expired syncToken, we get a Google_Service_Exception with a 410 status code.
            try {
                $list = $this->getGoogleRequest($service, $tokens); 
            // If we catch a Google_Service_Exception with a 410 status code.
            } catch (\Google_Service_Exception $e) {
                if ($e->getCode() === 410) {
                    // Remove the synchronization's token.
                    $this->synchronization->update(['token' => null]);  
                    // Drop all items (delegate this task to the subclasses).
                    $this->dropAllSyncedItems();
                    // Start again.
                    return $this->handle(); 
                }   
                throw $e;   
            }
            foreach ($list->getItems() as $item) {
                // The sub class is responsible for mapping the data into our database.
                $this->syncItem($item);
            }
            // Get the new page token from the response.
            $pageToken = $list->getNextPageToken();
        // Continue until the new page token is null.
        } while ($pageToken);
        // When we're done, store the next syncToken and update the last_synchroni
        $this->synchronization->update([
            'token' => $list->getNextSyncToken(),
            'last_synchronized_at' => now(),
        ]);
    }
    // abstract public function getGoogleService();
    abstract public function getGoogleRequest($service, $options);
    abstract public function syncItem($item);
    abstract public function dropAllSyncedItems();
}