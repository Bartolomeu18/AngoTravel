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
        Schema::create('viagens', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); 
            $table->unsignedBigInteger('autocarro_id');
            $table->unsignedBigInteger('provincia_origem_id');
            $table->unsignedBigInteger('provincia_destino_id');
            $table->date('data_partida');
            $table->time('hora_partida');
            $table->date('data_chegada')->nullable();
            $table->time('hora_chegada')->nullable();
            $table->decimal('preco', 10, 2);
            $table->integer('lugares_disponiveis');
            $table->enum('status', ['agendada', 'em_andamento', 'concluida', 'cancelada'])->default('agendada');
            $table->unsignedBigInteger('criado_por'); // agente que cadastrou
            $table->timestamps();
               // 🔗 Relacionamentos
            $table->foreign('autocarro_id')->references('id')->on('autocarros')->onDelete('cascade');
            $table->foreign('provincia_origem_id')->references('id')->on('provincias')->onDelete('cascade');
            $table->foreign('provincia_destino_id')->references('id')->on('provincias')->onDelete('cascade');
            $table->foreign('criado_por')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viagens');
    }
};
