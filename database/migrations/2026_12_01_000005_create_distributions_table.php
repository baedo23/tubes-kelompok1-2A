<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('claim_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('courier_name');
            $table->unsignedInteger('portions_delivered');
            $table->dateTime('distributed_at');
            $table->string('proof_photo')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'delivered'])->default('delivered');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};