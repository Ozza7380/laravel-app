<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }
        });

        // Backfill username for any existing rows.
        DB::table('users')->whereNull('username')->orderBy('id')->each(function ($user) {
            $base = 'user_' . $user->id;
            DB::table('users')->where('id', $user->id)->update([
                'username' => $base,
            ]);
        });

        $driver = Schema::getConnection()->getDriverName();

        // Make username non-nullable.
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY username VARCHAR(255) NOT NULL");
        }

        // Make email nullable to align with username-based auth (keeps existing column for compatibility).
        if (Schema::hasColumn('users', 'email') && $driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY email VARCHAR(255) NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        if (Schema::hasColumn('users', 'email') && $driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY email VARCHAR(255) NOT NULL");
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
