<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balances', function (Blueprint $table) {
            if (!Schema::hasColumn('balances', 'voucher_file')) {
                $table->string('voucher_file')->nullable()->after('voucher_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('balances', function (Blueprint $table) {
            if (Schema::hasColumn('balances', 'voucher_file')) {
                $table->dropColumn('voucher_file');
            }
        });
    }
};
