<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->enum('condition_type', [
                'purchases_count',
                'total_spent',
                'single_purchase',
            ]);
            $table->decimal('condition_value', 12, 2)->unsigned();
            $table->unsignedBigInteger('points_reward')->default(0);
            $table->foreignId('badge_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
