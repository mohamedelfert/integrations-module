# Integrations Module

A **Laravel module** (built on [nwidart/laravel-modules](https://github.com/nWidart/laravel-modules)) that connects the **8WORX CRM** to third-party services. It exposes authenticated API endpoints for managing integration credentials and syncing data with external platforms, so the core CRM stays decoupled from each provider's API.

## Integrations

- **Mailchimp** — list audiences, check subscription status, add/update subscribers, and unsubscribe contacts.
- **Google** — connect Google accounts and track synchronization state (`GoogleAccount`, `Synchronization`).
- **Ithmaar ERP** — forward customer actions to the Ithmaar ERP (AMF) endpoint.
- **LeadsMart** — inbound webhook that stores leads pushed from LeadsMart into the CRM.
- **Contact search** — look up a CRM contact by phone number (protected by the `search-leads` token scope).

## API overview

All routes live under `/api/v1/integrations` and require API authentication plus the `HasIntegrationsModule` middleware, which ensures the tenant's plan includes the integrations module.

| Method | Endpoint | Description |
|---|---|---|
| GET | `/mailchimp/lists` | List Mailchimp audiences |
| GET | `/mailchimp/emailListsIDs` | Get Mailchimp list IDs |
| POST | `/mailchimp/checkIsSubscribedToList` | Check if an email is subscribed to a list |
| POST | `/mailchimp/checkSubscriberStatus` | Get a subscriber's status |
| POST | `/mailchimp/addUpdateSubscriber` | Add or update a subscriber |
| POST | `/mailchimp/unsubscribe` | Unsubscribe a contact |
| GET | `/keys` | List stored integration keys |
| POST | `/keys/store` | Store a new integration key |
| POST | `/keys/update` | Update an integration key |
| POST | `/keys/delete` | Delete an integration key |
| POST | `/ithmaar-erp/amf/customers/do-actions` | Send customer actions to Ithmaar ERP |
| POST | `/search-data/contact-by-phone-number` | Find a contact by phone number |
| POST | `/webhook/leadsmart` | Receive leads from LeadsMart |

## Module structure

```
Config/       Module configuration
Console/      Artisan commands
Database/     Migrations, seeders, and factories
Entities/     Module entities
Events/       Domain events
Http/         Controllers (Api / Web / Actions), middleware, requests, resources
Jobs/         Queued jobs (e.g. background synchronization)
Models/       Eloquent models, including Google account & sync models
Observers/    Model observers
Providers/    IntegrationsServiceProvider, IntegrationsEventServiceProvider
Resources/    Views and frontend assets
Routes/       api.php and web.php route definitions
Services/     Provider service classes (e.g. Services/Google)
Tests/        Module tests
```

## Installation

This module is designed to run inside the 8WORX CRM Laravel application. To add it to a Laravel app that uses `nwidart/laravel-modules`:

1. Place the module in your application's `Modules/Integrations` directory.
2. Register the providers (auto-discovered via `composer.json` / `module.json`):
   - `Modules\Integrations\Providers\IntegrationsServiceProvider`
   - `Modules\Integrations\Providers\IntegrationsEventServiceProvider`
3. Run the module migrations:

```bash
php artisan module:migrate Integrations
```

4. Make sure the module is enabled in `modules_statuses.json`:

```json
{
    "Integrations": true
}
```

5. Configure each provider's credentials through the module's keys API (`/api/v1/integrations/keys`) or the CRM settings UI.

## Requirements

- A Laravel application with `nwidart/laravel-modules`
- API authentication configured for the `auth:api` guard
- Valid credentials for the providers you enable (Mailchimp, Google, Ithmaar ERP, LeadsMart)
