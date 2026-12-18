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
            $table->string('phone', 25)->nullable()->after('email');
            $table->string('province_code', 10)->nullable()->after('phone');
            $table->string('province', 100)->nullable()->after('province_code');
            $table->string('regency_code', 10)->nullable()->after('province');
            $table->string('regency', 100)->nullable()->after('regency_code');
            $table->string('village_code', 20)->nullable()->after('regency');
            $table->string('village', 100)->nullable()->after('village_code');
            $table->string('address', 255)->nullable()->after('village');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'province_code',
                'province',
                'regency_code',
                'regency',
                'village_code',
                'village',
                'address',
            ]);
        });
    }
};
