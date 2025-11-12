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
        Schema::create('class_subject_teachers', function (Blueprint $table) {
             $table->id();

            $table->unsignedBigInteger('school_class_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('teacher_id');

            // Foreign keys
            $table->foreign('school_class_id')
                  ->references('id')
                  ->on('school_classes')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreign('subject_id')
                  ->references('id')
                  ->on('subjects')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teachers')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Prevent duplicate entries
            $table->unique(
                ['school_class_id', 'subject_id', 'teacher_id'],
                'cs_teacher_unique'
            );

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_subject_teachers');
    }
};
