<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDataToIntegrationRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('integration_requests', function (Blueprint $table) {
            $table->string('url', 255)->after('id');
            $table->string('request_method', 255)->after('url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('integration_requests', function (Blueprint $table) {
            $table->dropColumn('url');
            $table->dropColumn('request_method');
        });
    }
}
