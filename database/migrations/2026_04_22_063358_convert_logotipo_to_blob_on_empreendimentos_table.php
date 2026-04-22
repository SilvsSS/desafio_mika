<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE empreendimentos MODIFY logotipo LONGBLOB NULL');

        Schema::table('empreendimentos', function (Blueprint $table) {
            $table->string('logotipo_nome')->nullable()->after('logotipo');
            $table->string('logotipo_mime', 100)->nullable()->after('logotipo_nome');
            $table->unsignedInteger('logotipo_tamanho')->nullable()->after('logotipo_mime');
        });
    }

    public function down(): void
    {
        Schema::table('empreendimentos', function (Blueprint $table) {
            $table->dropColumn([
                'logotipo_nome',
                'logotipo_mime',
                'logotipo_tamanho',
            ]);
        });

        DB::statement('ALTER TABLE empreendimentos MODIFY logotipo LONGTEXT NULL');
    }
};