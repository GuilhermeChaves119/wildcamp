<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->onDelete('cascade');
            $table->string('nome', 150);
            $table->text('descricao');
            $table->decimal('preco', 8, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('peso_gramas')->nullable();
            $table->string('nivel_sobrevivencia', 50);
            $table->string('imagem_url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
