<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration


    {
        public function up()
{
    Schema::table('tests', function (Blueprint $table) {
        $table->enum('cpri_status', ['Pending', 'Approved', 'Rejected'])->default('Pending')->after('status');
    });
}
public function down()
{
    Schema::table('tests', function (Blueprint $table) {
        $table->dropColumn('cpri_status');
    });
}
    };