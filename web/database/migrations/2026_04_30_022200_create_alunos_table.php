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
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_aluno');
            $table->integer('numero_presenca')->default(0);
            $table->integer('numero_faltas')->default(0);
            $table->decimal('media_nota_todas_disciplinas', 5, 2)->default(0);
            $table->decimal('media_dias_atraso_mensalidades', 5, 2)->default(0);
            $table->decimal('media_acessos_mensais_plataforma_ead', 8, 2)->default(0);
            $table->integer('risco')->nullable();
            $table->integer('probabilidade')->nullable();
            $table->text('explicacao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
