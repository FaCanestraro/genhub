<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Favorito de template era uma coluna global (templates.is_favorite): qualquer cliente
     * mudava a galeria de todos. Passa a ser por empresa. Os favoritos globais antigos não têm
     * dono para herdar, então são descartados.
     */
    public function up(): void
    {
        Schema::create('template_favorites', function (Blueprint $table) {
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['company_id', 'template_id']);
        });

        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn('is_favorite');
        });
    }

    public function down(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->boolean('is_favorite')->default(false);
        });

        Schema::dropIfExists('template_favorites');
    }
};
