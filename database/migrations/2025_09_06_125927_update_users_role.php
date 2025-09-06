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
            //Modify user_type enum
            $table->enum('user_type', ['user', 'admin', 'merchant'])->default('user')->change();

            // Add role column (only relevant for admin/merchant)
            $table->enum('role', ['read', 'read_write'])->nullable()->after('user_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rollback to old values
            $table->enum('user_type', ['admin', 'customer', 'sub_admin', 'guest'])->default('customer')->change();
            $table->dropColumn('role');
        });
    }
};
