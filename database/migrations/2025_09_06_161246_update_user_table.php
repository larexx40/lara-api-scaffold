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
            // Wallet balances
            $table->decimal('wallet_balance', 10, 2)->default(0)->after('password');
            $table->decimal('cashback_balance', 10, 2)->default(0)->after('wallet_balance');

            // Security & verification
            $table->string('user_pin')->nullable()->after('cashback_balance');
            $table->boolean('bvn_verified')->default(false)->after('user_pin');
            $table->boolean('phone_verified')->default(false)->after('bvn_verified');

            // Personal details
            $table->date('dob')->nullable()->after('phone_verified');
            $table->enum('sex', ['male', 'female', 'other'])->nullable()->after('dob');

            // OTP fields
            $table->string('otp')->nullable()->after('sex');
            $table->timestamp('otp_expires_at')->nullable()->after('otp');
            $table->enum('otp_reason', ['registration', 'password_reset', 'two_factor', 'other'])->nullable()->after('otp_expires_at');

            // PIN security tracking
            $table->integer('invalid_pin_tries')->default(0)->after('otp_reason');
            $table->timestamp('invalid_pin_tries_at')->nullable()->after('invalid_pin_tries');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'wallet_balance',
                'cashback_balance',
                'user_pin',
                'bvn_verified',
                'phone_verified',
                'dob',
                'sex',
                'otp',
                'otp_expires_at',
                'otp_reason',
                'invalid_pin_tries',
                'invalid_pin_tries_at',
            ]);
        });
    }
};
