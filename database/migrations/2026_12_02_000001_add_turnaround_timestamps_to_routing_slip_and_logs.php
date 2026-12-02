<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Timestamps used by the Slip Turnaround report (records officers):
     *
     *  routing_slip.sent_to_pres_at  : Records Office routed the slip to the President's Office
     *  routing_slip.pres_returned_at : President's Office routed the slip back to Records (status 1 -> 2)
     *  logs.acknowledged_at          : the routed personnel acknowledged the slip
     */
    public function up()
    {
        Schema::table('routing_slip', function (Blueprint $table) {
            if (!Schema::hasColumn('routing_slip', 'sent_to_pres_at')) {
                $table->dateTime('sent_to_pres_at')->nullable()->after('date_received');
                $table->index('sent_to_pres_at', 'routing_slip_sent_to_pres_at_idx');
            }
            if (!Schema::hasColumn('routing_slip', 'pres_returned_at')) {
                $table->dateTime('pres_returned_at')->nullable()->after('sent_to_pres_at');
                $table->index('pres_returned_at', 'routing_slip_pres_returned_at_idx');
            }
        });

        Schema::table('logs', function (Blueprint $table) {
            if (!Schema::hasColumn('logs', 'acknowledged_at')) {
                $table->dateTime('acknowledged_at')->nullable()->after('viewed_at');
            }
        });

        // ---- Backfill what can be known reliably for existing data ----

        // The slip was routed to the President's Office when it was created.
        // (updated_at is re-assigned to itself so it never changes, even if the
        //  live database has "ON UPDATE CURRENT_TIMESTAMP" on that column)
        DB::table('routing_slip')
            ->whereNull('sent_to_pres_at')
            ->update([
                'sent_to_pres_at' => DB::raw('created_at'),
                'updated_at'      => DB::raw('updated_at'),
            ]);

        // Slips still "Routed back to Records" (status 2): their last update is
        // the President's Office routing them back.
        DB::table('routing_slip')
            ->where('route_status', 2)
            ->whereNull('pres_returned_at')
            ->update([
                'pres_returned_at' => DB::raw('updated_at'),
                'updated_at'       => DB::raw('updated_at'),
            ]);

        // Acknowledged logs: updated_at is set when the log is acknowledged
        // (the "viewed" update does not touch updated_at).
        DB::table('logs')
            ->where('status_update', 3)
            ->whereNull('acknowledged_at')
            ->update([
                'acknowledged_at' => DB::raw('updated_at'),
                'updated_at'      => DB::raw('updated_at'),
            ]);
    }

    public function down()
    {
        Schema::table('logs', function (Blueprint $table) {
            if (Schema::hasColumn('logs', 'acknowledged_at')) {
                $table->dropColumn('acknowledged_at');
            }
        });

        Schema::table('routing_slip', function (Blueprint $table) {
            if (Schema::hasColumn('routing_slip', 'pres_returned_at')) {
                $table->dropIndex('routing_slip_pres_returned_at_idx');
                $table->dropColumn('pres_returned_at');
            }
            if (Schema::hasColumn('routing_slip', 'sent_to_pres_at')) {
                $table->dropIndex('routing_slip_sent_to_pres_at_idx');
                $table->dropColumn('sent_to_pres_at');
            }
        });
    }
};
