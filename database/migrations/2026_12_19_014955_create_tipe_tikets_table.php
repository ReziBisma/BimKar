<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel master tipe tiket
        Schema::create('tipe_tikets', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        // 2. Kolom relasi di tabel tikets
        Schema::table('tikets', function (Blueprint $table) {
            $table->foreignId('tipe_tiket_id')
                ->nullable()
                ->after('event_id')
                ->constrained('tipe_tikets')
                ->restrictOnDelete(); // tipe yang masih dipakai tidak bisa dihapus
        });

        // 3. Pindahkan data lama (enum reguler/premium) ke tabel baru
        $now = now();
        foreach (['reguler' => 'Reguler', 'premium' => 'Premium'] as $lama => $nama) {
            $id = DB::table('tipe_tikets')->insertGetId([
                'nama' => $nama,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('tikets')->where('tipe', $lama)->update(['tipe_tiket_id' => $id]);
        }

        // 4. Hapus kolom enum lama
        Schema::table('tikets', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }

    public function down(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            $table->enum('tipe', ['reguler', 'premium'])->default('reguler')->after('event_id');
        });

        $tipe = DB::table('tipe_tikets')->pluck('nama', 'id');
        foreach (DB::table('tikets')->get() as $tiket) {
            $nama = strtolower($tipe[$tiket->tipe_tiket_id] ?? '');
            DB::table('tikets')->where('id', $tiket->id)
                ->update(['tipe' => $nama === 'premium' ? 'premium' : 'reguler']);
        }

        Schema::table('tikets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tipe_tiket_id');
        });

        Schema::dropIfExists('tipe_tikets');
    }
};