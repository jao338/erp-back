---
name: integration-tests
description: Crie ou revise testes Integration do backend ERP para validar a colaboração entre Actions, banco de dados, transações e componentes concretos. Use quando o foco for a integração entre componentes, sem necessidade de testar a API via HTTP.
---

# Integration Tests — Backend ERP

## Objetivo

Verificar se componentes concretos do backend colaboram corretamente, especialmente quando uma operação envolve persistência, relacionamentos, transações ou efeitos colaterais.

O foco é a integração entre componentes, não a resposta HTTP completa. Se o comportamento que precisa ser validado depende principalmente de uma rota, middleware ou contrato HTTP, prefira um teste Feature.

## Contexto e convenções

- Backend Laravel 11, PHP `^8.2` e PHPUnit `^11`.
- Código de domínio utiliza o namespace `ERP\`, mapeado para `domain/`.
- O projeto utiliza Actions. Antes de testar ou criar uma implementação, localize a Action e os componentes reais envolvidos.
- Os testes usam `Tests\TestCase`.
- `tests/TestCase.php` utiliza `RefreshDatabase`, `Queue::fake()` e `Notification::fake()`.
- `phpunit.xml` configura SQLite em memória para testes.
- Use os testes existentes como referência de estilo e preserve a estrutura atual de `tests/Integration/`.

## Antes de escrever um teste

1. Leia `tests/TestCase.php` e os testes de integração existentes.
2. Inspecione a Action ou o componente que será testado e seus colaboradores reais.
3. Confira models, relacionamentos, migrations, transações e efeitos colaterais envolvidos.
4. Verifique factories, helpers e testes semelhantes antes de criar novos.
5. Defina qual integração concreta o teste pretende validar.
6. Não invente classes, campos, factories, contratos ou regras de negócio.

## Quando usar Integration

Use Integration quando o comportamento depende da colaboração entre componentes concretos, por exemplo:

- Action e banco de dados.
- Persistência de um registro e seus relacionamentos.
- Operação que altera múltiplos registros dentro de uma transação.
- Rollback após falha em uma operação transacional.
- Integração com fila, e-mail ou notificação.
- Componentes que colaboram para gerar, persistir ou validar um código de acesso.
- Consistência entre documento, itens, estoque e estado, quando essas regras existirem na implementação.

Um teste Integration não precisa chamar uma rota HTTP.

Evite duplicar o mesmo cenário já coberto por Feature sem uma justificativa clara. Um Feature pode validar o fluxo da API, enquanto um Integration pode validar um cenário de persistência ou rollback mais específico.

## Estrutura e nomes

Organize por domínio e preserve as convenções existentes. Exemplo de referência:

```text
tests/Integration/
├── Auth/
├── Product/
├── Shopping/
└── Sale/
