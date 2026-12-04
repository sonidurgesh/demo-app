<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('miners', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('ip_address', 45);
            $table->string('pool_url');
            $table->string('worker_name');

            // User who created this miner
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // 1 = Active, 0 = Inactive
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('miners');
    }
};
