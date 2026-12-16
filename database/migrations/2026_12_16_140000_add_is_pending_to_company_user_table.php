<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Convite para quem já tem conta fica pendente até a própria pessoa aceitar: antes, o dono
     * de qualquer empresa vinculava um usuário existente sem consentimento. Default false para
     * vínculos atuais e para os criados no cadastro/seeders continuarem ativos.
     */
    public function up(): void
    {
        Schema::table('company_user', function (Blueprint $table) {
            $table->boolean('is_pending')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('company_user', function (Blueprint $table) {
            $table->dropColumn('is_pending');
        });
    }
};
