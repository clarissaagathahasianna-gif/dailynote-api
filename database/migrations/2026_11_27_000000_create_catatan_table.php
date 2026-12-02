<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('catatan', function (Blueprint $table) {
            $table->id();                       // bigint identity, primary key
            $table->string('judul', 150);
            $table->text('isi');
            $table->date('tanggal');
            $table->string('kategori', 20);
            $table->timestamps();               // created_at, updated_at
        });

        // Supabase: aktifkan RLS agar tabel tidak bisa diakses langsung
        // lewat API publik Supabase. Laravel tetap bisa karena memakai
        // koneksi PostgreSQL langsung (role postgres).
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE catatan ENABLE ROW LEVEL SECURITY');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan');
    }
};
