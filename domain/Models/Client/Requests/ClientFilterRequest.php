<?php

namespace ERP\Models\Client\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientFilterRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'nome' => [
                'string',
                'max:255',
            ],
            'cpf' => [
                'string',
                'max:11',
            ],
            'cnpj' => [
                'string',
                'max:14',
            ],
            'email' => [
                'string',
            ],
            'telefone' => [
                'string',
                'max:13',
            ],
            'campo_ordenacao' => [
                'sometimes',
                'nullable',
                'string',
                Rule::in(['created_at', 'updated_at', 'uuid', 'id']),
            ],
            'tipo_ordenacao' => [
                'sometimes',
                'nullable',
                'string',
                Rule::in(['ASC', 'DESC']),
            ],
        ];
    }
}
