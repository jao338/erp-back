# ERP Backend

## Objetivo
API REST responsável pelas regras de negócio do ERP.

## Stack
- Laravel 11
- PHP 8.2+
- MySQL
- Redis
- Horizon
- Sanctum

## Arquitetura
- Organização por domínio.
- Actions para operações de negócio.
- Controllers responsáveis pelo fluxo HTTP.
- Form Requests para validação.
- API Resources para respostas, quando utilizados.

## Regras
- Não introduzir Services ou Repositories.
- Respeitar as convenções existentes.
- Utilizar transações em operações que precisam de atomicidade.
- Considerar concorrência em operações de estoque.
