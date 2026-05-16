<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tornar department nullable (deprecated, será removido no futuro)
        DB::statement('ALTER TABLE internal_requests ALTER COLUMN department DROP NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE internal_requests ALTER COLUMN department SET NOT NULL');
    }
};
