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
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id('id_classroom');
            $table->foreignId('teacher_id')->constrained('users', 'id_user')->onDelete('cascade'); // Guru pengampu
            $table->foreignId('subject_id')->constrained('subjects', 'id_subject')->onDelete('cascade'); // Mata pelajaran terkait
            $table->string('name'); // Contoh: 'XI IPA - Sejarah Peminatan', 'X IPS - PPKN'
            $table->string('academic_year', 9); // Menampung '2026/2027'
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->string('enrollment_code')->unique(); // Kode unik bergabung, contoh: 'SEJ11IPA'
            $table->timestamps();

            $table->index(['teacher_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
