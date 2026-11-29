<?php

namespace ERP\Models\Client\Requests;

use ERP\Enums\PersonType;
use ERP\Models\Client\Client;
use ERP\Rules\VerifyIfIsCNPJRule;
use ERP\Rules\VerifyIfIsCPFRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
{
    public function rules(): array
    {
        $personId = null;
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $clientUuid = $this->route('client');
            $personId   = Client::where('uuid', $clientUuid)->value('person_id');
        }

        return [
            'tipo'     => [
                'required',
                Rule::enum(PersonType::class)
            ],
            'nome'     => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('person', 'name')->ignore($personId)
            ],
            'cpf'      => [
                'bail',
                'nullable',
                'string',
                'size:11',
                'required_if:tipo,1',
                'prohibited_if:tipo,2',
                new VerifyIfIsCPFRule(),
                Rule::unique('person', 'cpf')->ignore($personId),
            ],
            'cnpj'     => [
                'bail',
                'nullable',
                'string',
                'size:14',
                'required_if:tipo,2',
                'prohibited_if:tipo,1',
                new VerifyIfIsCNPJRule(),
                Rule::unique('person', 'cnpj')->ignore($personId),
            ],
            'email'    => [
                'nullable',
                'string',
                'email'
            ],
            'telefone' => [
                'nullable',
                'string',
                'max:13'
            ],
        ];
    }
}
