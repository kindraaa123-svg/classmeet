<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('id');
            $table->string('phone_number', 30)->nullable()->after('email');
            $table->foreignId('class_id')->nullable()->after('phone_number')->constrained('classes')->nullOnDelete();
            $table->foreignId('role_id')->nullable()->after('class_id')->constrained('roles')->nullOnDelete();
            $table->string('level', 50)->nullable()->after('role_id');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropConstrainedForeignId('class_id');
            $table->dropUnique('users_username_unique');
            $table->dropColumn(['username', 'phone_number', 'level', 'deleted_at']);
        });
    }
};
