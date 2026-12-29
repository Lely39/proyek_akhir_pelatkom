<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Menambah data pembayaran pada tabel bookings. */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->string('metode_bayar')->nullable();     // tunai atau transfer
            $t->string('status_bayar')->default('belum'); // belum, menunggu, lunas
            $t->string('bukti_bayar')->nullable();      // lokasi file bukti transfer
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['metode_bayar', 'status_bayar', 'bukti_bayar']));
    }
};
