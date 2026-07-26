<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('startups', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
            $table->string('sector_ar', 100)->nullable()->after('sector');
            $table->string('stage_ar', 100)->nullable()->after('stage');
        });
    }

    public function down(): void
    {
        Schema::table('startups', function (Blueprint $table) {
            $table->dropColumn(['name_ar', 'sector_ar', 'stage_ar']);
        });
    }
};
