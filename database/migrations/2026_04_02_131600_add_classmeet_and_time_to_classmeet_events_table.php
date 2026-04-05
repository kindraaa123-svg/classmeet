<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classmeet_events', function (Blueprint $table) {
            $table->foreignId('classmeet_id')->nullable()->after('id')->constrained('classmeets')->nullOnDelete();
            $table->time('start_time')->nullable()->after('event_date');
            $table->time('end_time')->nullable()->after('start_time');
        });

        DB::table('classmeet_events')
            ->whereNull('start_time')
            ->update([
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
            ]);
    }

    public function down(): void
    {
        Schema::table('classmeet_events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('classmeet_id');
            $table->dropColumn(['start_time', 'end_time']);
        });
    }
};
