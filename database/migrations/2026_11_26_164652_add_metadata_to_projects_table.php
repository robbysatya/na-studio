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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('client_name', 120)->nullable()->after('title');
            $table->string('service', 40)->nullable()->after('client_name');
            $table->string('location', 120)->nullable()->after('service');
            $table->unsignedSmallInteger('year')->nullable()->after('location');
            $table->decimal('area_m2', 10, 2)->nullable()->after('year');
            $table->string('link_url', 255)->nullable()->after('area_m2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'client_name',
                'service',
                'location',
                'year',
                'area_m2',
                'link_url',
            ]);
        });
    }
};
