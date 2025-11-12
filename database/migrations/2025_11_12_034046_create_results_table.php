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
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('subject_id');
            $table->integer('marks_obtained');
            $table->string('grade')->nullable();

            $table->foreign('exam_id')
                            ->references('id')
                            ->on('exams')
                            ->cascadeOnUpdate()
                            ->cascadeOnDelete();

            $table->foreign('student_id')
                            ->references('id')
                            ->on('students')
                            ->cascadeOnUpdate()
                            ->cascadeOnDelete();

            $table->foreign('subject_id')
                            ->references('id')
                            ->on('subjects')
                            ->cascadeOnUpdate()
                            ->cascadeOnDelete();

             $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
