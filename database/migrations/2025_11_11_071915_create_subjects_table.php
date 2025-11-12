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
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_class_id');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->string('subject_name');
            $table->string('subject_code')->unique();

            $table->foreign('school_class_id')
                            ->references('id')
                            ->on('school_classes')
                            ->cascadeOnUpdate()
                            ->cascadeOnDelete();

            $table->foreign('teacher_id')
                            ->references('id')
                            ->on('teachers')
                            ->cascadeOnUpdate()
                            ->nullOnDelete();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
