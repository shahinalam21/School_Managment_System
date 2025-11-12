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
        Schema::create('school_classes', function (Blueprint $table) {

            $table->id();
            $table->string('class_name');
            $table->string('class_code')->unique();
            $table->string('section')->nullable();
            $table->unsignedBigInteger('teacher_id')->nullable();

            $table->foreign('teacher_id')
                        ->references('id')
                        ->on('teachers')
                        ->cascadeOnUpdate()
                        ->restrictOnDelete();

             $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};
