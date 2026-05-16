<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignUuid('profile_id')->nullable()->constrained('profiles')->nullOnDelete();
            $table->foreignUuid('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->string('phone')->nullable();
            $table->string('job_title')->nullable();
            $table->string('department_name')->nullable();
            $table->string('status')->default('active'); // active, inactive
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['profile_id']);
            $table->dropForeign(['area_id']);
            $table->dropColumn(['profile_id', 'area_id', 'phone', 'job_title', 'department_name', 'status']);
        });
    }
};
