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
            $table->string('username')->unique()->after('id');
            $table->string('full_name')->nullable()->after('email');
            $table->string('avatar')->nullable()->after('full_name');
            $table->string('session_id')->nullable()->after('avatar');
            $table->boolean('notification')->default(false)->after('session_id');
            $table->timestamp('password_changed_at')->nullable()->after('remember_token');
            $table->json('old_passwords')->nullable()->after('password_changed_at');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'full_name',
                'avatar',
                'session_id',
                'notification',
                'password_changed_at',
                'old_passwords',
                'deleted_at',
            ]);
        });
    }
};
