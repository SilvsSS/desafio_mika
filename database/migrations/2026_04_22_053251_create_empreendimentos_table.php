<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empreendimentos', function (Blueprint $table) {
            $table->id();
            $table->string('descricao', 100);
            $table->string('nome_abreviado', 20);
            $table->string('cod_sap', 5);
            $table->string('endereco', 100);
            $table->date('dt_entrega');
            $table->decimal('perc_max_financiamento', 5, 2);
            $table->boolean('log_ativo')->default(true);
            $table->longText('logotipo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empreendimentos');
    }
};