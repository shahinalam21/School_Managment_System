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
        Schema::create('marks', function (Blueprint $table) {
             $table->id();
            $table->string('exam_name');
            $table->date('exam_date');
            $table->unsignedBigInteger('class_id');

            $table->foreign('class_id')
                        ->references('id')
                        ->on('school_classes')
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
        Schema::dropIfExists('marks');
    }
};
