
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('id', 'user_id');
            $table->dropColumn('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('firstname')->after('user_id');
            $table->string('lastname')->after('firstname');
            $table->string('username')->unique()->after('email');
            $table->enum('role', ['user', 'admin'])
                ->default('user')
                ->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['firstname', 'lastname', 'username', 'role']);
            $table->renameColumn('user_id', 'id');
            $table->string('name')->nullable();
        });
    }
};
