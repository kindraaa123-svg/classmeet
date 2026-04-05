<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('classmeet_registrations', function (Blueprint $table) {
            $table->foreignId('leader_id')->nullable()->after('student_id')->constrained('users')->nullOnDelete();
            $table->string('group_code', 50)->nullable()->after('leader_id');
            $table->index(['event_id', 'group_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classmeet_registrations', function (Blueprint $table) {
            $table->dropIndex('classmeet_registrations_event_id_group_code_index');
            $table->dropConstrainedForeignId('leader_id');
            $table->dropColumn('group_code');
        });
    }
};
