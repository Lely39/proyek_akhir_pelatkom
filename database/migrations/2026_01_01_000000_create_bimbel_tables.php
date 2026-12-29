<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Menambah role user serta membuat tabel programs dan bookings. */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        Schema::create('programs', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('jenjang');
            $t->string('jadwal');
            $t->unsignedInteger('harga');
            $t->unsignedInteger('kuota');
            $t->text('deskripsi');
            $t->timestamps();
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('program_id')->constrained();
            $t->date('tanggal_mulai');
            $t->string('no_hp', 15);
            $t->unsignedInteger('harga');
            $t->string('status')->default('menunggu');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('programs');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
