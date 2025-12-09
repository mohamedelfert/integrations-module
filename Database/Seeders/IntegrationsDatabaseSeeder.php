<?php

namespace Modules\Integrations\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class IntegrationsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(KeysTableSeeder::class);
        $this->call(GoogleAccountsPermissionsSeeder::class);
        $this->call(GoogleAccountsGroupPermissionsSeeder::class);
        $this->call(GoogleAccountsUserPermissionsSeeder::class);
    }
}
