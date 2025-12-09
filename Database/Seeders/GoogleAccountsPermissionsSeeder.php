<?php

namespace Modules\Integrations\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GoogleAccountsPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::table('permissions')->insert([
            // Manage Google Accounts
            [
                'id' => 76,
                'parent_id' => null,
                'name' => 'Manage Google Accounts',
                'slug' => 'manage-google-accounts',
                'is_hidden' => 0,
                'created_at' => Carbon::now(),
                'module_id' => 16
            ],
            [
                'id' => 77,
                'parent_id' => 76,
                'name' => 'Index Google Accounts',
                'slug' => 'index-google-accounts',
                'is_Hidden' => 0,
                'created_at' => Carbon::now(),
                'module_id' => 16
            ],
            [
                'id' => 78,
                'parent_id' => 76,
                'name' => 'Add Google Account',
                'slug' => 'add-google-account',
                'is_Hidden' => 0,
                'created_at' => Carbon::now(),
                'module_id' => 16
            ],
            [
                'id' => 79,
                'parent_id' => 76,
                'name' => 'Delete Google Account',
                'slug' => 'delete-google-account',
                'is_Hidden' => 0,
                'created_at' => Carbon::now(),
                'module_id' => 16
            ],
        ]);
    }
}
