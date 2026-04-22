<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE empreendimentos ADD logotipo_thumb LONGBLOB NULL AFTER logotipo_tamanho');

        Schema::table('empreendimentos', function (Blueprint $table) {
            $table->string('logotipo_thumb_mime', 100)->nullable()->after('logotipo_thumb');
            $table->unsignedInteger('logotipo_thumb_tamanho')->nullable()->after('logotipo_thumb_mime');
        });
    }

    public function down(): void
    {
        Schema::table('empreendimentos', function (Blueprint $table) {
            $table->dropColumn([
                'logotipo_thumb',
                'logotipo_thumb_mime',
                'logotipo_thumb_tamanho',
            ]);
        });
    }
};