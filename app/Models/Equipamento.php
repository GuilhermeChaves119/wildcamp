<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipamento extends Model
{
    use HasFactory;

    protected $table = 'equipamentos';

    protected $fillable = [
        'categoria_id',
        'nome',
        'descricao',
        'preco',
        'stock',
        'peso_gramas',
        'nivel_sobrevivencia',
        'imagem_url',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'stock' => 'integer',
        'peso_gramas' => 'integer',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
