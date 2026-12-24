---
name: feature-tests
description: Crie ou revise testes Feature para a API HTTP do backend ERP, cobrindo rotas, autenticação, validação, respostas, persistência e regras de negócio observáveis. Use ao testar endpoints ou fluxos completos da API.
---

# Feature Tests — Backend ERP

## Objetivo

Criar testes automatizados que validem o comportamento observável da API do ERP por meio de requisições HTTP.

Um teste Feature deve verificar o fluxo relevante da API — por exemplo, rota, middleware, autenticação, validação, controller, Actions, persistência e resposta — conforme o cenário.

## Contexto e convenções

- Backend Laravel 11, PHP `^8.2` e PHPUnit `^11`.
- Rotas da API atualmente definidas em `routes/api.php`.
- Código de domínio utiliza o namespace `ERP\`, mapeado para `domain/`.
- Os testes usam `Tests\TestCase`.
- `tests/TestCase.php` utiliza `RefreshDatabase`, aplica `Queue::fake()` e `Notification::fake()` e configura a chave de criptografia de teste.
- `phpunit.xml` configura SQLite em memória, cache, sessão e mailer para testes.
- Use `tests/Feature/ExampleTest.php` como referência de estilo. Não copie suas asserções sem verificar o comportamento real da rota.
- Mantenha os testes organizados por domínio e preserve a estrutura existente em `tests/Feature/`.

## Antes de escrever um teste

1. Leia o `ExampleTest.php` e o `Tests\TestCase` atual.
2. Confira a rota e seus middlewares em `routes/api.php` e em quaisquer arquivos de rotas relacionados.
3. Leia o controller, a Action chamada, as validações, os models e os relacionamentos necessários.
4. Verifique testes semelhantes e reutilize factories ou helpers existentes quando forem adequados.
5. Confirme o contrato real: método HTTP, URI, autenticação, status, formato da resposta e efeitos no banco.
6. Não invente campos, factories, rotas, Actions ou respostas.

## Quando usar Feature

Use Feature quando o objetivo for validar o comportamento da API por HTTP, incluindo:

- Acesso público ou protegido.
- Autenticação e autorização.
- Validação de payload.
- Status HTTP e estrutura JSON.
- Criação, leitura, atualização e exclusão de recursos.
- Persistência e relacionamentos observáveis pela API.
- Regras de negócio acionadas pelo endpoint.
- Efeitos de sucesso ou falha no fluxo completo.

Não use Feature como substituto de testes de integração focados em componentes concretos. Evite duplicar o mesmo cenário nas duas suítes sem uma razão clara.

## Estrutura e nomes

Organize os arquivos por domínio e preserve a convenção existente. Exemplo de referência:

```text
tests/Feature/
├── Auth/
├── Product/
├── Supplier/
├── Client/
├── Shopping/
└── Sale/
