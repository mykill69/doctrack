<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * routing_slip.rerouted_at: when the slip was last re-routed.
     * Printed as the date on the re-routed page of the Routing Slip form.
     */
    public function up()
    {
        if (!Schema::hasColumn('routing_slip', 'rerouted_at')) {
            Schema::table('routing_slip', function (Blueprint $table) {
                $table->dateTime('rerouted_at')->nullable()->after('pres_returned_at');
            });
        }

        // Existing re-routed slips keep the date they print today (updated_at),
        // but later edits will no longer change it.
        DB::table('routing_slip')
            ->whereNotNull('assigned_to')
            ->whereNull('rerouted_at')
            ->update([
                'rerouted_at' => DB::raw('updated_at'),
                'updated_at'  => DB::raw('updated_at'),
            ]);
    }

    public function down()
    {
        if (Schema::hasColumn('routing_slip', 'rerouted_at')) {
            Schema::table('routing_slip', function (Blueprint $table) {
                $table->dropColumn('rerouted_at');
            });
        }
    }
};
