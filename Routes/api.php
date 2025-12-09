<?php

use Illuminate\Http\Request;
use Modules\Integrations\Http\Controllers\Api\V1\Webhook\LeadsMartController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['namespace' => 'Api'], function() {
    Route::group(['namespace' => 'V1', 'prefix' => 'v1'], function() {
        Route::group(['middleware' => ['auth:api', 'HasIntegrationsModule', 'localization']], function() {
            Route::group(['prefix' => 'integrations'], function() {
                Route::group(['prefix' => 'google', 'namespace' => 'Google'], function() {
                    //
                });
                Route::group(['prefix' => 'mailchimp','namespace' => 'MailChimp'], function() {
                    Route::get('lists', 'MailChimpController@getLists');
                    Route::get('emailListsIDs', 'MailChimpController@getEmailListsIDs');
                    Route::post('checkIsSubscribedToList', 'MailChimpController@checkIsSubscribedToList');
                    Route::post('checkSubscriberStatus', 'MailChimpController@checkSubscriberStatus');
                    Route::post('addUpdateSubscriber', 'MailChimpController@addUpdateSubscriber');
                    Route::post('unsubscribe', 'MailChimpController@unsubscribe');
                });
                Route::group(['prefix' => 'keys'], function() {
                    Route::get('/', 'KeysController@getKeys');
                    Route::post('store', 'KeysController@store');
                    Route::post('update', 'KeysController@update');
                    Route::post('delete', 'KeysController@delete');
                });
                Route::group(['prefix' => 'ithmaar-erp','namespace' => 'IthmaarERP'], function() {
                    Route::group(['prefix' => 'amf'], function() {
                        Route::group(['prefix' => 'customers'], function() {
                            Route::post('do-actions', 'IthmaarERPController@doActionAmf');
                        });
                    });
                });
                Route::group(['prefix' => 'search-data', 'middleware' => ['scope:search-leads']], function() {
                    Route::post('contact-by-phone-number', 'SearchDataController@searchContactByPhoneNumber');
                });
                Route::post('/webhook/leadsmart', [LeadsMartController::class, 'storeLead'])->name('webhook.leadsmart');
            });
        });
    });
});