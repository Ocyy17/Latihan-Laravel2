<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFileTypeToPortofoliosTable extends Migration
{
    public function up()
    {
        // Pertama, pastikan kolom 'file' ada
        if (!Schema::hasColumn('portofolios', 'file')) {
            Schema::table('portofolios', function (Blueprint $table) {
                $table->string('file')->nullable();
            });
        }

        // Kemudian tambahkan kolom file_type
        Schema::table('portofolios', function (Blueprint $table) {
            $table->string('file_type')->nullable()->after('file');
        });
    }

    public function down()
    {
        Schema::table('portofolios', function (Blueprint $table) {
            $table->dropColumn('file_type');
            // Jangan drop kolom file karena mungkin digunakan
        });
    }
}