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
        Schema::create('dinossauros', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('periodo')->nullable();
            $table->string('dieta')->nullable();
            $table->string('comprimento')->nullable();
            $table->string('peso')->nullable();
            $table->text('descricao')->nullable();
            $table->text('imagem_url')->nullable();
            $table->string('tipo_cadastro')->default('manual');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dinossauros');
    }
};
