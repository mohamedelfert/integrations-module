<?php

namespace Modules\Integrations\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class IntegrationsEventServiceProvider extends ServiceProvider
{
    protected $listen = [
        /**
         * Google
         * GoogleAccount Events
         */
        'google_account.created' => [
            'Modules\Integrations\Events\Google\GoogleAccountEvents@googleAccountCreated',
        ],
        'google_account.updated' => [
            'Modules\Integrations\Events\Google\GoogleAccountEvents@googleAccountUpdated',
        ],
        'google_account.saved' => [
            'Modules\Integrations\Events\Google\GoogleAccountEvents@googleAccountUpdated',
        ],
        'google_account.deleted' => [
            'Modules\Integrations\Events\Google\GoogleAccountEvents@googleAccountDeleted',
        ],
        'google_account.restored' => [
            'Modules\Integrations\Events\Google\GoogleAccountEvents@googleAccountUpdated',
        ],

        /**
         * Google
         * Synchronization Events
         */
        'synchronization.creating' => [
            'Modules\Integrations\Events\Google\SynchronizationEvents@synchronizationCreating',
        ],
        'synchronization.created' => [
            'Modules\Integrations\Events\Google\SynchronizationEvents@synchronizationCreated',
        ],
        'synchronization.updated' => [
            'Modules\Integrations\Events\Google\SynchronizationEvents@synchronizationUpdated',
        ],
        'synchronization.saved' => [
            'Modules\Integrations\Events\Google\SynchronizationEvents@synchronizationUpdated',
        ],
        'synchronization.deleting' => [
            'Modules\Integrations\Events\Google\SynchronizationEvents@synchronizationDeleting',
        ],
        'synchronization.deleted' => [
            'Modules\Integrations\Events\Google\SynchronizationEvents@synchronizationDeleted',
        ],

         // Key Events
        'key.created' => [
            'Modules\Integrations\Events\KeyEvents@keyCreated',
        ],
        'key.updated' => [
            'Modules\Integrations\Events\KeyEvents@keyUpdated',
        ],
        'key.saved' => [
            'Modules\Integrations\Events\KeyEvents@keySaved',
        ],
        'key.deleted' => [
            'Modules\Integrations\Events\KeyEvents@keyDeleted',
        ],
        'key.restored' => [
            'Modules\Integrations\Events\KeyEvents@keyRestored',
        ],
    ];
}