<?php

namespace Modules\Integrations\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use DB;
use Cache;

class HasIntegrationsModule
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Workaround for locahost use
        $current_host = request()->getHttpHost();
        $current_host = str_replace(":8000", "", $current_host);
        $current_host = str_replace(":8080", "", $current_host);
        $current_host = str_replace(":3001", "", $current_host);

        // Check the hostnames that has this module
        // Provide the hosts that are allowed to use the integrations module
        $hosts = Cache::rememberForever('has_integrations_module', function() {
            $integrations_module = DB::connection('mysql')->table('modules')->where('name', 'Integrations Module')->first();
            $integrations_module_packages = DB::connection('mysql')->table('package_modules')->where('module_id', $integrations_module->id)->pluck('package_id')->toArray();
            $package_hosts = DB::connection('mysql')->table('host_details')->whereIn('package_id', $integrations_module_packages)->pluck('host_id')->toArray();
            $hostnames = DB::connection('mysql')->table('hostnames')->whereIn('id', $package_hosts)->pluck('fqdn')->toArray();
            return $hostnames;
        });

        if(!in_array($current_host, $hosts)):
            abort(404);
        endif;

        return $next($request);
    }
}
