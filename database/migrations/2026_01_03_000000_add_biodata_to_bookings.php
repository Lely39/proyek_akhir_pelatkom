<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Menambah waktu reservasi dan biodata pemesan. */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // nullable agar data pesanan lama tetap aman
            $table->string('waktu', 5)->nullable();
            $table->string('nama_pemesan', 100)->nullable();
            $table->string('asal_sekolah', 100)->nullable();
            $table->string('alamat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $table) => $table->dropColumn(['waktu', 'nama_pemesan', 'asal_sekolah', 'alamat']));
    }
};
