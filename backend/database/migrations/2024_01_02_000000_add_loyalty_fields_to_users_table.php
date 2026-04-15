<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('loyalty_points')->default(0)->after('password');
            $table->decimal('total_spent', 12, 2)->unsigned()->default(0)->after('loyalty_points');
            $table->boolean('is_admin')->default(false)->after('total_spent');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['loyalty_points', 'total_spent', 'is_admin']);
        });
    }
};
