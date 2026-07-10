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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('timetable_id')->constrained()->cascadeOnDelete();
            $table->date('attendance_date');
            $table->integer('present_count')->default(0);
            $table->integer('absent_count')->default(0);
            $table->string('photograph_path'); // Live capture group photo
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            // Ensure attendance is only submitted once per timetable session
            $table->unique(['batch_id', 'timetable_id']);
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
