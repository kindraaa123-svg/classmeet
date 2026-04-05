<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('website_tagline', 180)->nullable()->after('website_name');
            $table->string('login_ribbon_text', 80)->nullable()->after('support_info');
            $table->string('login_welcome_title', 180)->nullable()->after('login_ribbon_text');
            $table->text('login_welcome_description')->nullable()->after('login_welcome_title');
            $table->string('login_form_lead', 180)->nullable()->after('login_welcome_description');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'website_tagline',
                'login_ribbon_text',
                'login_welcome_title',
                'login_welcome_description',
                'login_form_lead',
            ]);
        });
    }
};
