<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration {
    public function up()
    {
        Schema::table('customer', function (Blueprint $table) {
            $table->renameColumn('id', 'id_customer');
            $table->renameColumn('name', 'nama_lengkap');
        });
    }

    public function down()
    {
        Schema::table('customer', function (Blueprint $table) {
            $table->renameColumn('nama_lengkap', 'name');
            $table->renameColumn('id_customer', 'id');
        });
    }
};

