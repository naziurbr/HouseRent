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
    Schema::table('users', function (Blueprint $table) {
        $table->string('full_name')->after('id')->nullable();
        $table->string('user_name')->after('full_name')->nullable();
        $table->string('first_phoneNumber')->after('user_name')->nullable();
        $table->string('role')->after('email')->default('tenant');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['full_name', 'user_name', 'first_phoneNumber', 'role']);
    });
}
};
