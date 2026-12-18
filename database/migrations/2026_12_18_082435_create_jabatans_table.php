<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel jabatan
        Schema::create('jabatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        // 2. Jabatan awal
        $sekarang = now();
        foreach (['Tukang', 'Kenek'] as $nama) {
            DB::table('jabatans')->insert([
                'nama' => $nama, 'created_at' => $sekarang, 'updated_at' => $sekarang,
            ]);
        }

        // 3. Kolom penghubung di pekerjas
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->foreignId('jabatan_id')->nullable()->after('nama')
                ->constrained('jabatans')->restrictOnDelete();
        });

        // 4. Pindahkan data lama: cocokkan teks jabatan dengan tabel jabatans
        DB::statement('UPDATE pekerjas p JOIN jabatans j ON j.nama = p.jabatan SET p.jabatan_id = j.id');

        // 5. Hapus kolom teks yang lama
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->dropColumn('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('pekerjas', function (Blueprint $table) {
            $table->string('jabatan')->nullable()->after('nama');
        });

        DB::statement('UPDATE pekerjas p JOIN jabatans j ON j.id = p.jabatan_id SET p.jabatan = j.nama');

        Schema::table('pekerjas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jabatan_id');
        });

        Schema::dropIfExists('jabatans');
    }
};