<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLeadsmartConfigToIntegrationRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('integration_requests', function (Blueprint $table) {
            $table->string('url')->default('')->change();
            $table->boolean('is_config')->default(false)->after('response');
            $table->string('request_method')->nullable()->change();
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
            $table->dropColumn('is_config');
        });
    }
}
