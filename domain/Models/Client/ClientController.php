<?php

namespace ERP\Models\Client;

use App\Http\Controllers\Controller;
use ERP\Models\Client\Actions\IndexAction;
use ERP\Models\Client\Actions\ShowAction;
use ERP\Models\Client\Actions\LookupAction;
use ERP\Models\Client\Actions\CreateAction;
use ERP\Models\Client\Actions\UpdateAction;
use ERP\Models\Client\Actions\DestroyAction;
use ERP\Models\Client\Requests\ClientFilterRequest;
use ERP\Models\Client\Requests\ClientRequest;
use ERP\Models\Client\Resources\ClientResource;
use ERP\Docs\Schemas\Client\ClientCollectionResponseSchema;
use ERP\Docs\Schemas\Client\ClientLookupResponseSchema;
use ERP\Docs\Schemas\Client\ClientRequestSchema;
use ERP\Docs\Schemas\Client\ClientShowResponseSchema;
use ERP\Docs\Schemas\Errors\NotFoundResponseSchema;
use ERP\Docs\Schemas\Errors\UnauthorizedResponseSchema;
use ERP\Docs\Schemas\Errors\ValidationErrorResponseSchema;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class ClientController extends Controller {

    #[OA\Get(
        path: '/api/clients',
        summary: 'Lista clientes',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'nome', in: 'query', description: 'Filtra pelo nome do cliente', required: false, schema: new OA\Schema(type: 'string', maxLength: 255)),
            new OA\Parameter(name: 'cpf', in: 'query', description: 'Filtra pelo CPF do cliente', required: false, schema: new OA\Schema(type: 'string', maxLength: 11)),
            new OA\Parameter(name: 'email', in: 'query', description: 'Filtra pelo e-mail do cliente', required: false, schema: new OA\Schema(type: 'string', format: 'email')),
            new OA\Parameter(name: 'cnpj', in: 'query', description: 'Filtra pelo CNPJ do cliente', required: false, schema: new OA\Schema(type: 'string', maxLength: 14)),
            new OA\Parameter(name: 'telefone', in: 'query', description: 'Filtra pelo telefone do cliente', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'campo_ordenacao', in: 'query', description: 'Campo usado na ordenação: created_at, updated_at, uuid ou id', required: false, schema: new OA\Schema(type: 'string', enum: ['created_at', 'updated_at', 'uuid', 'id'], example: 'created_at')),
            new OA\Parameter(name: 'tipo_ordenacao', in: 'query', description: 'Direção da ordenação', required: false, schema: new OA\Schema(type: 'string', enum: ['ASC', 'DESC'], example: 'DESC')),
            new OA\Parameter(name: 'por_pagina', in: 'query', description: 'Quantidade de itens por página; padrão 20', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, default: 20)),
            new OA\Parameter(name: 'page', in: 'query', description: 'Número da página', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Clientes listados com paginação', content: new OA\JsonContent(ref: ClientCollectionResponseSchema::class)),
            new OA\Response(response: 401, description: 'Usuário não autenticado', content: new OA\JsonContent(ref: UnauthorizedResponseSchema::class)),
            new OA\Response(response: 422, description: 'Erro de validação dos filtros', content: new OA\JsonContent(ref: ValidationErrorResponseSchema::class)),
        ]
    )]
    public function index(ClientFilterRequest $request, IndexAction $action): JsonResource
    {
        return ClientResource::collection($action->handle($request->all()));
    }

    #[OA\Get(
        path: '/api/clients/{uuid}',
        summary: 'Retorna um cliente',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'uuid', in: 'path', description: 'UUID do cliente', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cliente retornado com sucesso', content: new OA\JsonContent(ref: ClientShowResponseSchema::class)),
            new OA\Response(response: 401, description: 'Usuário não autenticado', content: new OA\JsonContent(ref: UnauthorizedResponseSchema::class)),
            new OA\Response(response: 404, description: 'Cliente não encontrado', content: new OA\JsonContent(ref: NotFoundResponseSchema::class)),
        ]
    )]
    public function show(string $uuid, ShowAction $action): JsonResource
    {
        return new ClientResource($action->handle($uuid));
    }

    #[OA\Post(
        path: '/api/clients',
        summary: 'Cria um cliente',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: ClientRequestSchema::class)),
        responses: [
            new OA\Response(response: 200, description: 'Cliente criado com sucesso', content: new OA\JsonContent(ref: ClientShowResponseSchema::class)),
            new OA\Response(response: 401, description: 'Usuário não autenticado', content: new OA\JsonContent(ref: UnauthorizedResponseSchema::class)),
            new OA\Response(response: 422, description: 'Erro de validação', content: new OA\JsonContent(ref: ValidationErrorResponseSchema::class)),
        ]
    )]
    public function store(ClientRequest $request, CreateAction $action): JsonResource
    {
        return new ClientResource($action->handle($request->validated()));
    }

    #[OA\Put(
        path: '/api/clients/{uuid}',
        summary: 'Atualiza um cliente',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'uuid', in: 'path', description: 'UUID do cliente', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: ClientRequestSchema::class)),
        responses: [
            new OA\Response(response: 204, description: ''),
            new OA\Response(response: 401, description: 'Usuário não autenticado', content: new OA\JsonContent(ref: UnauthorizedResponseSchema::class)),
            new OA\Response(response: 404, description: 'Cliente não encontrado', content: new OA\JsonContent(ref: NotFoundResponseSchema::class)),
            new OA\Response(response: 422, description: 'Erro de validação', content: new OA\JsonContent(ref: ValidationErrorResponseSchema::class)),
        ]
    )]
    public function update(string $uuid, ClientRequest $request, UpdateAction $action): Response
    {
        $action->handle($uuid, $request->validated());

        return response()->noContent();
    }

    #[OA\Delete(
        path: '/api/clients/{uuid}',
        summary: 'Inativa um cliente',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'uuid', in: 'path', description: 'UUID do cliente', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 204, description: ''),
            new OA\Response(response: 401, description: 'Usuário não autenticado', content: new OA\JsonContent(ref: UnauthorizedResponseSchema::class)),
            new OA\Response(response: 404, description: 'Cliente não encontrado', content: new OA\JsonContent(ref: NotFoundResponseSchema::class)),
        ]
    )]
    public function destroy(string $uuid, DestroyAction $action): Response
    {
        $action->handle($uuid);

        return response()->noContent();
    }

    #[OA\Get(
        path: '/api/lookups/clients',
        summary: 'Lista clientes para seleção',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Clientes disponíveis para lookup', content: new OA\JsonContent(ref: ClientLookupResponseSchema::class)),
            new OA\Response(response: 401, description: 'Usuário não autenticado', content: new OA\JsonContent(ref: UnauthorizedResponseSchema::class)),
        ]
    )]
    public function lookup(LookupAction $action): JsonResponse
    {
        return response()->json(['data' => ($action->handle())]);
    }
}
