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
            $table->date('event_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('classmeet_events')->whereNull('event_date')->update([
            'event_date' => now()->toDateString(),
        ]);

        Schema::table('classmeet_events', function (Blueprint $table) {
            $table->date('event_date')->nullable(false)->change();
        });
    }
};
