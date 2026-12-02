<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'required',
                'string',
                'min:3',
                'max:100',
                Rule::unique('categorias', 'nome')->ignore($this->route('categoria')),
            ],
            'descricao' => ['nullable', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.min' => 'O nome da categoria deve ter pelo menos :min caracteres.',
            'nome.max' => 'O nome da categoria não pode ultrapassar :max caracteres.',
            'nome.unique' => 'Já existe uma categoria com esse nome.',
            'descricao.min' => 'A descrição deve ter pelo menos :min caracteres.',
            'descricao.max' => 'A descrição não pode ultrapassar :max caracteres.',
        ];
    }
}
