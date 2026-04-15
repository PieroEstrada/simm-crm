<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToProtocolsAndPromotions extends Migration
{
    public function up()
    {
        Schema::table('protocols', function (Blueprint $table) {
            $table->string('image_path', 255)->nullable()->after('observations');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->string('image_path', 255)->nullable()->after('notes');
        });
    }

    public function down()
    {
        Schema::table('protocols', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
}
