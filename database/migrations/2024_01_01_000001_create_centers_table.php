<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centers', function (Blueprint $table) {
            $table->id();
            $table->string('center_name');
            $table->string('center_code')->unique();
            $table->string('building_name')->nullable();
            $table->text('address')->nullable();
            $table->string('village')->nullable();
            $table->string('block')->nullable();
            $table->string('district')->default('Baran');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('coordinator_id')->nullable();

            // Audit columns
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->tinyInteger('is_deleted')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centers');
    }
};
