<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('stylist_schedules', function (Blueprint $table) {
            $table->timestamps(); // menambahkan created_at & updated_at
        });
    }

    public function down()
    {
        Schema::table('stylist_schedules', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
