<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(
[
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ],
    'namespace' => 'Web'
],
function()
{
    Route::group(['middleware' => ['web', 'auth', '2fa']], function() {
        Route::prefix('integrations')->group(function() {
            Route::group(['middleware' => ['HasIntegrationsModule']], function() {
                Route::group(['prefix' => 'google', 'namespace' => 'Google'], function() {
                    Route::group(['middleware' => ['hasPermission:index-google-accounts']], function() {
                        // Managing Google accounts.
                        Route::get('/', 'GoogleController@index')->name('integrations.google.index');
                    });
                    Route::group(['middleware' => ['hasPermission:add-google-account']], function() {
                        // GET because we do not request additional data via a form.
                        Route::get('oauth', 'GoogleController@store')->name('integrations.google.store');
                    });
                    Route::post('webhook', 'GoogleWebhookController@invoke')->name('integrations.google.webhook');
                    Route::group(['middleware' => ['hasPermission:delete-google-account']], function() {
                        Route::delete('{googleAccount}', 'GoogleController@destroy')->name('integrations.google.destroy');
                    });
                });
                Route::group(['prefix' => 'mailchimp','namespace' => 'MailChimp'], function() {
                    Route::get('lists', 'MailChimpController@getLists')->name('integrations.mailchimp.lists');
                    Route::get('emailListsIDs', 'MailChimpController@getEmailListsIDs')->name('integrations.mailchimp.emailListsIDs');
                    Route::post('checkIsSubscribedToList', 'MailChimpController@checkIsSubscribedToList')->name('integrations.mailchimp.checkIsSubscribedToList');
                    Route::post('checkSubscriberStatus', 'MailChimpController@checkSubscriberStatus')->name('integrations.mailchimp.checkSubscriberStatus');
                    Route::post('addUpdateSubscriber', 'MailChimpController@addUpdateSubscriber')->name('integrations.mailchimp.addUpdateSubscriber');
                    Route::post('unsubscribe', 'MailChimpController@unsubscribe')->name('integrations.mailchimp.unsubscribe');
                });
                Route::group(['prefix' => 'easysoft-erp', 'namespace' => 'EasySoftErp'], function() {
                    Route::get('get-unit-installments/{unit_code}', 'EasySoftErpController@getUnitInstallments')->name('integrations.easy_soft.get_unit_installments');
                });
                
                /* Ithmaar ERP */
                Route::group(['prefix' => 'ithmaar-erp', 'namespace' => 'IthmaarErp'], function() {
                    Route::group(['prefix' => 'offers'], function() {
                        Route::get('create/{lead_id}', 'IthmaarErpController@createOffer')->name('integrations.ithmaar.offers.create');
                        Route::post('create-offer-master', 'IthmaarErpController@createOfferMaster')->name('integrations.ithmaar.offers.create_offer_master');
                        Route::post('store', 'IthmaarErpController@storeOffer')->name('integrations.ithmaar.offers.store');
                        Route::post('store-customer', 'IthmaarErpController@storeCustomer')->name('integrations.ithmaar.store_customer');
                    });
                });
                Route::prefix('keys')->group(function() {
                    Route::get('getKeys', 'KeysController@getKeys')->name('keys.getKeys');
                    Route::post('store', 'KeysController@store')->name('keys.store');
                    Route::post('update', 'KeysController@update')->name('keys.update');
                    Route::post('delete', 'KeysController@delete')->name('keys.delete');
                });
                Route::group(['prefix' => 'becalls','namespace' => 'BeCalls'], function() {
                    Route::post('search', 'BeCallsController@search')->name('activities.becalls.search');
                });
                Route::group(['prefix' => 'help-center','namespace' => 'HelpCenter'], function() {
                    Route::get('/', 'HelpCenterController@index')->name('integrations.help-centrer.index');
                    Route::post('search', 'HelpCenterController@search')->name('integrations.help-centrer.search');
                    Route::get('get-post-content/{id}', 'HelpCenterController@getPostContent')->name('integrations.help-centrer.get-post-content');
                });
            });
        });
    });
});
