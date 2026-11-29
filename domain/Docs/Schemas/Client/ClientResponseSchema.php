<?php

namespace ERP\Docs\Schemas\Client;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ClientResponse',
    required: ['tipo', 'nome', 'criado_em', 'atualizado_em', 'uuid']
)]
class ClientResponseSchema
{
    #[OA\Property(description: 'Tipo da pessoa: 1 = pessoa física, 2 = pessoa jurídica', type: 'integer', enum: [1, 2], example: 1)]
    public int $tipo;

    #[OA\Property(description: 'Nome do cliente', example: 'João da Silva')]
    public string $nome;

    #[OA\Property(description: 'CPF da pessoa', maxLength: 11, nullable: true, example: '12345678901')]
    public ?string $cpf;

    #[OA\Property(description: 'CNPJ da pessoa', maxLength: 14, nullable: true, example: '12345678000190')]
    public ?string $cnpj;

    #[OA\Property(description: 'E-mail da pessoa', format: 'email', nullable: true, example: 'joao@example.com')]
    public ?string $email;

    #[OA\Property(description: 'Telefone da pessoa', nullable: true, example: '5511999999999')]
    public ?string $telefone;

    #[OA\Property(description: 'Data de criação do cliente', format: 'date-time', example: '2026-01-15T10:30:00Z')]
    public string $criado_em;

    #[OA\Property(description: 'Data da última atualização do cliente', format: 'date-time', example: '2026-01-15T10:30:00Z')]
    public string $atualizado_em;

    #[OA\Property(description: 'Identificador único do cliente', format: 'uuid', example: '550e8400-e29b-41d4-a716-446655440000')]
    public string $uuid;
}
