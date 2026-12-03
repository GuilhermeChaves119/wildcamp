<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'min:3', 'max:150'],
            'descricao' => ['required', 'string', 'min:10', 'max:2000'],
            'preco' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'peso_gramas' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'nivel_sobrevivencia' => ['required', 'string', 'min:3', 'max:50'],
            'imagem_url' => [
                'nullable',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $eUrlValido = filter_var($value, FILTER_VALIDATE_URL) !== false
                        && preg_match('/^https?:\/\//i', $value);
                    $eCaminhoLocalAntigo = str_starts_with($value, '/');

                    if (! $eUrlValido && ! $eCaminhoLocalAntigo) {
                        $fail('O endereço da imagem não é um URL válido.');
                    }
                },
            ],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Seleciona uma categoria para o equipamento.',
            'categoria_id.exists' => 'A categoria selecionada não é válida.',
            'nome.required' => 'O nome do equipamento é obrigatório.',
            'nome.min' => 'O nome do equipamento deve ter pelo menos :min caracteres.',
            'nome.max' => 'O nome do equipamento não pode ultrapassar :max caracteres.',
            'descricao.required' => 'A descrição do equipamento é obrigatória.',
            'descricao.min' => 'A descrição deve ter pelo menos :min caracteres.',
            'descricao.max' => 'A descrição não pode ultrapassar :max caracteres.',
            'preco.required' => 'Indica o preço do equipamento.',
            'preco.numeric' => 'O preço tem de ser um valor numérico.',
            'preco.min' => 'O preço deve ser superior a 0.',
            'stock.required' => 'Indica a quantidade em stock.',
            'stock.integer' => 'O stock tem de ser um número inteiro.',
            'stock.min' => 'O stock não pode ser negativo.',
            'peso_gramas.integer' => 'O peso deve ser indicado em gramas (número inteiro).',
            'peso_gramas.min' => 'O peso deve ser de pelo menos :min grama.',
            'peso_gramas.max' => 'O peso não pode ultrapassar :max gramas.',
            'nivel_sobrevivencia.required' => 'Indica o nível de sobrevivência.',
            'nivel_sobrevivencia.min' => 'O nível de sobrevivência deve ter pelo menos :min caracteres.',
            'nivel_sobrevivencia.max' => 'O nível de sobrevivência não pode ultrapassar :max caracteres.',
            'imagem_url.max' => 'O endereço da imagem é demasiado longo.',
            'imagem.image' => 'O ficheiro enviado tem de ser uma imagem.',
            'imagem.mimes' => 'A imagem tem de estar num dos formatos: jpg, jpeg, png ou webp.',
            'imagem.max' => 'A imagem não pode exceder 2 MB (2048 KB).',
        ];
    }
}
