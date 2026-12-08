<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('account_admins', function (Blueprint $table) {
            if (! Schema::hasColumn('account_admins', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 30)->nullable()->after('ttl');
            }
        });
    }

    public function down(): void
    {
        Schema::table('account_admins', function (Blueprint $table) {
            if (Schema::hasColumn('account_admins', 'jenis_kelamin')) {
                $table->dropColumn('jenis_kelamin');
            }
        });
    }
};
