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
        Schema::table('classmeet_events', function (Blueprint $table) {
            $table->boolean('is_mandatory')->default(false)->after('status');
            $table->unsignedInteger('min_members')->default(5)->after('is_mandatory');
            $table->unsignedInteger('max_members')->default(5)->after('min_members');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classmeet_events', function (Blueprint $table) {
            $table->dropColumn(['is_mandatory', 'min_members', 'max_members']);
        });
    }
};
