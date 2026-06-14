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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id('id_attendance');
            $table->foreignId('class_session_id')->constrained('class_sessions', 'id_class_session')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users', 'id_user')->onDelete('cascade');
            $table->dateTime('clock_in');
            $table->enum('status', ['hadir', 'terlambat', 'sakit', 'izin', 'alpa'])->default('hadir');
            $table->timestamps();

            $table->unique(['class_session_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
