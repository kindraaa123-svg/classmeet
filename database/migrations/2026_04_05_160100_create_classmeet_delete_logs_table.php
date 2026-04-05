<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classmeet_delete_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classmeet_id')->nullable()->constrained('classmeets')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('deleted_by_name', 120);
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('deleted_at');
            $table->string('classmeet_name', 150);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classmeet_delete_logs');
    }
};
