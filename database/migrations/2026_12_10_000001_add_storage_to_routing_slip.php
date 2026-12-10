<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * routing_slip.storage: where the Records Office keeps the physical document
     * (typed on the Completed page, printed in the STORAGE column of the Print Logbook).
     */
    public function up()
    {
        if (!Schema::hasColumn('routing_slip', 'storage')) {
            Schema::table('routing_slip', function (Blueprint $table) {
                $table->string('storage', 255)->nullable()->after('other_remarks');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('routing_slip', 'storage')) {
            Schema::table('routing_slip', function (Blueprint $table) {
                $table->dropColumn('storage');
            });
        }
    }
};
