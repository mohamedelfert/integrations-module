<?php

namespace Modules\Integrations\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GoogleAccountsGroupPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::table('group_permissions')->insert([
            // Technical Support Group Permissions
            ['group_id' => 1, 'permission_id' => 76, 'created_at' => Carbon::now()],
            ['group_id' => 1, 'permission_id' => 77, 'created_at' => Carbon::now()],
            ['group_id' => 1, 'permission_id' => 78, 'created_at' => Carbon::now()],
            ['group_id' => 1, 'permission_id' => 79, 'created_at' => Carbon::now()],

            // General Managers Group Permissions
            ['group_id' => 2, 'permission_id' => 76, 'created_at' => Carbon::now()],
            ['group_id' => 2, 'permission_id' => 77, 'created_at' => Carbon::now()],
            ['group_id' => 2, 'permission_id' => 78, 'created_at' => Carbon::now()],
            ['group_id' => 2, 'permission_id' => 79, 'created_at' => Carbon::now()],

            // Account Managers Group Permissions
            ['group_id' => 3, 'permission_id' => 76, 'created_at' => Carbon::now()],
            ['group_id' => 3, 'permission_id' => 77, 'created_at' => Carbon::now()],
            ['group_id' => 3, 'permission_id' => 78, 'created_at' => Carbon::now()],
            ['group_id' => 3, 'permission_id' => 79, 'created_at' => Carbon::now()],
        ]);
    }
}
