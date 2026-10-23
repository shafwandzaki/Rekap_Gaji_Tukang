<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->unsignedInteger('gaji_harian')->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->dropColumn('gaji_harian');
        });
    }
};
