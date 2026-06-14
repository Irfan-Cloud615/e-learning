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
        Schema::create('discussions', function (Blueprint $table) {
            $table->id('id_discussion');
            // SEKARANG TERHUBUNG KE SESI PERTEMUAN
            $table->foreignId('class_session_id')->constrained('class_sessions', 'id_class_session')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users', 'id_user')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('discussions', 'id_discussion')->onDelete('cascade');
            $table->text('comment');
            $table->timestamps();

            $table->index(['class_session_id', 'parent_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discussions');
    }
};
