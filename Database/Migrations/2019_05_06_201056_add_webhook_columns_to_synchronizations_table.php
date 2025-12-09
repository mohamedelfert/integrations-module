<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddWebhookColumnsToSynchronizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('synchronizations', function (Blueprint $table) {
            $table->string('resource_id')->nullable()->after('last_synchronized_at');
            $table->datetime('expired_at')->nullable()->after('resource_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('synchronizations', function (Blueprint $table) {
            $table->dropColumn('resource_id');
            $table->dropColumn('expired_at');
        });
    }
}
