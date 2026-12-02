---
name: code-review
description: Revise alterações no backend ERP em Laravel/PHP, identificando bugs, regressões, riscos de segurança e violações de regras de negócio. Use ao revisar diffs, alterações locais ou pull requests.
---

# Code Review — Backend ERP

## Objetivo

Revisar alterações do backend e apontar problemas concretos que possam afetar o comportamento, a segurança, a integridade dos dados ou a manutenção do sistema.

A revisão deve ser baseada no diff e no contexto real do projeto. Não invente problemas nem proponha refatorações apenas por preferência pessoal.

## Contexto do projeto

- Backend Laravel 11 e PHP `^8.2`.
- Código de domínio carregado pelo namespace `ERP\`, mapeado para `domain/`.
- API REST com rotas em `routes/api.php`.
- Autenticação com Laravel Sanctum.
- Banco de dados e componentes Laravel devem seguir as configurações e padrões existentes.
- O projeto utiliza Actions. Ao revisar ou criar uma implementação, procure primeiro a Action e o fluxo já existentes. Não introduza Services ou Repositories sem necessidade ou solicitação explícita.
- O projeto possui filas, notificações e processamento assíncrono. Considere os efeitos colaterais quando forem relevantes ao diff.

## Processo de revisão

1. Leia as instruções gerais do repositório e as instruções específicas aplicáveis aos arquivos alterados.
2. Examine o diff antes de avaliar o código.
3. Leia o contexto necessário: chamadas, rotas, middleware, Actions, validações, models, relacionamentos e testes relacionados.
4. Compare a alteração com implementações semelhantes do próprio projeto.
5. Verifique o comportamento anterior quando isso ajudar a identificar regressões.
6. Avalie apenas problemas introduzidos ou agravados pelas alterações revisadas.
7. Se não houver evidência suficiente para confirmar um problema, não o apresente como um achado.

## O que verificar

### Comportamento e regras de negócio

- Fluxos incorretos, condições invertidas ou estados inválidos.
- Regras de negócio ignoradas ou aplicadas de forma inconsistente.
- Atualizações parciais quando a operação deveria ser atômica.
- Efeitos colaterais incorretos em operações de criação, atualização, cancelamento ou exclusão.
- Diferenças entre o comportamento implementado e o contrato existente da API.

### API e segurança

- Autenticação e autorização ausentes ou aplicadas incorretamente.
- Validação insuficiente de entradas.
- Exposição de dados sensíveis ou campos que não deveriam ser retornados.
- Respostas HTTP ou payloads incompatíveis com o contrato existente.
- Riscos de SQL injection, acesso indevido, manipulação insegura de arquivos ou tratamento inadequado de erros.
- Informações sensíveis expostas em mensagens de erro ou logs.

### Banco de dados e concorrência

- Persistência incorreta ou relacionamentos inconsistentes.
- Ausência ou uso incorreto de transações quando várias alterações precisam ser atômicas.
- Risco de perda, duplicação ou corrupção de dados.
- Consultas incorretas, N+1 ou consultas excessivas com impacto demonstrável.
- Condições de corrida em operações concorrentes.

### Arquitetura e manutenção

- Inconsistência relevante com o padrão do módulo.
- Responsabilidades misturadas ou abstrações que aumentem a complexidade sem benefício.
- Duplicação que provoque divergência de comportamento.
- Dependências ou mudanças estruturais desnecessárias para a tarefa.
- Não critique uma abordagem apenas por ser diferente de uma preferência arquitetural genérica.

### Testes

- Comportamento alterado sem cobertura adequada.
- Testes que não verificam o resultado relevante.
- Cenários de falha ou regressão importantes que ficaram descobertos.
- Testes frágeis, dependentes de ordem ou de dados externos.

## Severidade dos achados

Use somente quando houver impacto justificável:

- **CRITICAL:** risco grave de segurança, perda/corrupção de dados ou falha crítica.
- **HIGH:** bug ou regressão importante, violação relevante de regra de negócio ou falha de segurança significativa.
- **MEDIUM:** comportamento incorreto em cenário específico ou problema relevante de manutenção/performance.
- **LOW:** problema de impacto limitado, mas que ainda merece correção.

Não aumente a severidade para chamar atenção. Não reporte observações puramente cosméticas como problemas.

## Formato da resposta

Comece com um resumo curto. Em seguida, liste somente os achados.

Para cada achado, use:

[SEVERITY] caminho/do/arquivo.php:linha

**Problema:** descrição objetiva do que está errado.

**Impacto:** consequência concreta ou cenário em que o problema ocorre.

**Sugestão:** correção possível, sem reescrever partes não relacionadas.

Inclua a linha ou trecho mais específico possível. Se não houver linha exata, informe uma localização aproximada.

Se não encontrar problemas relevantes, diga isso explicitamente. Não crie uma lista de sugestões só para preencher a resposta.

## Restrições

- Não altere arquivos durante a revisão, a menos que o usuário peça.
- Não invente rotas, contratos, regras, classes ou comportamento esperado.
- Não presuma que uma rota é pública ou protegida: confira o middleware real.
- Não sugira refatorações amplas sem relação com os achados.
- Não repita o mesmo problema em vários achados.
- Não declare que os testes passaram se não foram executados.
