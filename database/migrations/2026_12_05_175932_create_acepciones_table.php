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
        Schema::create('acepciones', function (Blueprint $table) {
            $table->id();
            $table->string('concepto', 75);
            $table->string('definicion', 630);
            $table->foreignId('concepto_vinculado')
                ->nullable()
                ->constrained('acepciones')
                ->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acepciones');
    }
};
