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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('gender', 50);
            $table->date('dob');
            $table->string('aadhaar_number', 12);
            $table->string('mobile_number', 15);
            $table->string('educational_qualification');
            $table->string('current_educational_status');
            $table->string('category');
            $table->text('address');
            $table->string('village');
            $table->string('block');
            $table->string('district');
            $table->string('photo_path')->nullable();
            $table->enum('registration_status', ['Draft', 'Submitted'])->default('Draft');
            $table->timestamps();

            // Unique aadhaar per center
            $table->unique(['center_id', 'aadhaar_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
