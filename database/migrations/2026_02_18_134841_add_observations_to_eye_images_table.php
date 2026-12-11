<?php
// database/migrations/[timestamp]_add_observations_to_eye_images_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('eye_images', function (Blueprint $table) {
            if (!Schema::hasColumn('eye_images', 'observations')) {
                $table->text('observations')->nullable()->after('type_mime');
            }
        });
    }

    public function down()
    {
        Schema::table('eye_images', function (Blueprint $table) {
            $table->dropColumn('observations');
        });
    }
};