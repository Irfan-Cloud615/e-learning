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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id('id_assignment');
            // SEKARANG TERHUBUNG KE SESI PERTEMUAN
            $table->foreignId('class_session_id')->constrained('class_sessions', 'id_class_session')->onDelete('cascade');
            $table->string('title');
            $table->text('instructions');
            $table->string('file_path')->nullable();
            $table->dateTime('deadline_at'); // Tetap aktif mandiri meskipun status sesi kelas ditutup
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
