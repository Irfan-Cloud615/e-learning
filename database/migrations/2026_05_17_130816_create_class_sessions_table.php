<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id('id_class_session');
            $table->foreignId('classroom_id')->constrained('classrooms', 'id_classroom')->onDelete('cascade');
            $table->string('session_title'); // Contoh: 'Pertemuan 1: Pengenalan Ruang Lingkup'
            $table->enum('status', ['terbuka', 'tertutup'])->default('terbuka'); // Mengunci/membuka ABSENSI saja
            $table->dateTime('opened_at');
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_sessions');
    }
};
