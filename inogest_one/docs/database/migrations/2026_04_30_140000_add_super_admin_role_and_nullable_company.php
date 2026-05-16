<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Make company_id nullable and add super_admin role in a DB-safe way.
        // Avoid using ->change() on enums for Postgres; use raw statements.

        // 1) Make company_id nullable
        if (Schema::hasColumn('users', 'company_id')) {
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");

            if ($driver === 'pgsql') {
                DB::statement('ALTER TABLE "users" ALTER COLUMN "company_id" DROP NOT NULL');
            } else {
                // MySQL / SQLite: attempt change (may require doctrine/dbal)
                Schema::table('users', function (Blueprint $table) {
                    $table->foreignUuid('company_id')->nullable()->change();
                });
            }
        }

        // 2) Add super_admin to enum (Postgres) or alter enum via change() for other drivers
        if (Schema::hasColumn('users', 'role')) {
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");

            if ($driver === 'pgsql') {
                // Older migrations created a VARCHAR with a CHECK constraint
                // named users_role_check. Update the check constraint to
                // include 'super_admin'. Safer than trying to mutate enum types.
                DB::statement('ALTER TABLE "users" DROP CONSTRAINT IF EXISTS users_role_check');
                DB::statement("ALTER TABLE \"users\" ADD CONSTRAINT users_role_check CHECK (role IN ('super_admin','admin','manager','user'))");
            } else {
                Schema::table('users', function (Blueprint $table) {
                    $table->enum('role', ['super_admin', 'admin', 'manager', 'user'])->default('user')->change();
                });
            }
        }
    }

    public function down(): void
    {
        // Revert company_id nullable
        if (Schema::hasColumn('users', 'company_id')) {
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");

            if ($driver === 'pgsql') {
                DB::statement('ALTER TABLE "users" ALTER COLUMN "company_id" SET NOT NULL');
            } else {
                Schema::table('users', function (Blueprint $table) {
                    $table->foreignUuid('company_id')->nullable(false)->change();
                });
            }
        }

        // Note: removing enum values in Postgres is non-trivial; we leave role as-is.
    }
};
