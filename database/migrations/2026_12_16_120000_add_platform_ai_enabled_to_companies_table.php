<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Empresas sem chave de IA própria só usam a GEMINI_API_KEY da plataforma quando o admin
     * libera — senão qualquer conta criada pelo /register gasta o crédito da plataforma.
     * Empresas que já existem continuam liberadas para não quebrar quem usa hoje.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('platform_ai_enabled')->default(false);
        });

        DB::table('companies')->update(['platform_ai_enabled' => true]);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('platform_ai_enabled');
        });
    }
};
