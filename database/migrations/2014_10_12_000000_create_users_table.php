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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstName', length:50)->nullable();
            $table->string('lastName', length:50)->nullable();
            $table->string('email', length: 50)->unique()->nullable();
            $table->string('mobile', length:50)->nullable();
            $table->string('password',length:255)->nullable();
            $table->tinyInteger('is_admin')->nullable()->comment('1 = superadmin, 2 = user');
            $table->string('otp',length:10)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        
    }
};
