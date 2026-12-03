<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0352_party', function (Blueprint $table) {
            $table->id();
            $table->string('learner_name');
            $table->string('guardian_name');
            $table->unsignedInteger('attendance_pct')->default(0);
            $table->date('enrolled_on')->nullable();
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0352_party');
    }
};
