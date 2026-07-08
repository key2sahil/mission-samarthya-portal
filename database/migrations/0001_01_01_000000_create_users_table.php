<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('mobile', 15)->nullable();
            $table->string('password');
            $table->enum('role', ['district_admin', 'center_coordinator']);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('must_change_password')->default(false);
            $table->boolean('profile_completed')->default(false);
            $table->unsignedBigInteger('center_id')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();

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
        Schema::dropIfExists('users');
    }
};
