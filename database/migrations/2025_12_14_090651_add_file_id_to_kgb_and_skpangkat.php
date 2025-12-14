<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kgb', function (Blueprint $table) {
            $table->string('file_id')->nullable()->change();
        });


        Schema::table('sk_pangkat', function (Blueprint $table) {
            $table->string('file_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kgb', function (Blueprint $table) {
            $table->string('file_id')->nullable()->change();
        });

        Schema::table('sk_pangkat', function (Blueprint $table) {
            $table->string('file_id')->nullable()->change();
        });
    }

};
