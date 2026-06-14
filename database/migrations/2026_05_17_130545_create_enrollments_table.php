<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id('id_enroll');
            $table->foreignId('student_id')->constrained('users', 'id_user')->onDelete('cascade'); // User ber-role siswa
            $table->foreignId('classroom_id')->constrained('classrooms', 'id_classroom')->onDelete('cascade'); // Kotak kelas yang diikuti
            $table->timestamps();

            // Menjamin siswa tidak bisa mendaftar ganda di kotak kelas yang sama
            $table->unique(['student_id', 'classroom_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
