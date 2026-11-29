<?php

namespace ERP\Docs\Schemas\Client;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ClientRequest',
    required: ['tipo', 'nome']
)]
class ClientRequestSchema
{
    #[OA\Property(description: 'Tipo da pessoa: 1 = pessoa física, 2 = pessoa jurídica', type: 'integer', enum: [1, 2], example: 1)]
    public int $tipo;

    #[OA\Property(description: 'Nome do cliente', minLength: 3, maxLength: 255, example: 'João da Silva')]
    public string $nome;

    #[OA\Property(description: 'CPF, obrigatório para pessoa física e incompatível com CNPJ', minLength: 11, maxLength: 11, nullable: true, example: '12345678901')]
    public ?string $cpf;

    #[OA\Property(description: 'CNPJ, obrigatório para pessoa jurídica e incompatível com CPF', minLength: 14, maxLength: 14, nullable: true, example: '12345678000190')]
    public ?string $cnpj;

    #[OA\Property(description: 'E-mail da pessoa', format: 'email', nullable: true, example: 'joao@example.com')]
    public ?string $email;

    #[OA\Property(description: 'Telefone da pessoa', nullable: true, example: '5511999999999')]
    public ?string $telefone;
}
