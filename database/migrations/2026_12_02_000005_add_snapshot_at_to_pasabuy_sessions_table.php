<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pasabuy_sessions', 'snapshot_at')) {
            Schema::table('pasabuy_sessions', function (Blueprint $table) {
                $table->timestamp('snapshot_at')->nullable()->after('status');
            });
        }

        // Backfill: closed/archived sessions whose products were snapshotted
        // get their snapshot timestamp from the earliest product snapshot.
        $sessions = DB::table('pasabuy_sessions')
            ->whereIn('status', ['closed', 'archived'])
            ->whereNull('snapshot_at')
            ->get();

        foreach ($sessions as $session) {
            $earliest = DB::table('products')
                ->where('pasabuy_session_id', $session->id)
                ->whereNotNull('snapshot_at')
                ->min('snapshot_at');

            if ($earliest) {
                DB::table('pasabuy_sessions')
                    ->where('id', $session->id)
                    ->update(['snapshot_at' => $earliest]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pasabuy_sessions', 'snapshot_at')) {
            Schema::table('pasabuy_sessions', function (Blueprint $table) {
                $table->dropColumn('snapshot_at');
            });
        }
    }
};
