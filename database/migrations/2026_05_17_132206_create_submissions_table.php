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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id('id_submission');
            $table->foreignId('assignment_id')->constrained('assignments', 'id_assignment')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users', 'id_user')->onDelete('cascade');
            $table->string('file_path');
            $table->dateTime('submitted_at');
            $table->unsignedTinyInteger('grade')->nullable();
            $table->text('teacher_feedback')->nullable();
            $table->timestamps();

            $table->unique(['assignment_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
