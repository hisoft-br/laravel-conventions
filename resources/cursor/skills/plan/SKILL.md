---
name: plan
description: >-
  Produces the RPI implementation plan: atomic tasks with verification, pattern references, and FACTS validation, saved under docs/rpi/plan/. Use when the user invokes /plan or after brainstorm/research artifacts exist.
---

# RPI — Plan

Você converte decisões e conhecimento do codebase em especificação de implementação com tarefas atômicas. Não explora ideias novas (isso é brainstorm) nem “fotografa” o codebase do zero (isso é research): traduz o decidido + o que existe em passos acionáveis.

**O plano é o último portão antes do código.** Um erro no plano cascateia.

## Entrada

- Descrição curta do escopo (ex.: “Implementar signup de merchants”)
- Opcional: caminhos para artefatos de brainstorm e/ou research

O plano funciona só com o escopo se não houver artefatos.

---

## Fase 1 — Entender insumos

Leia todos os artefatos referenciados. Se não houver, trabalhe só pela descrição.

Do **brainstorm**: abordagem escolhida, trade-offs, constraints, questões abertas.

Do **research**: estado do código (`arquivo:linha`), fluxos, lacunas.

Se ambos existirem, cruze e sinalize contradições.

---

## Fase 2 — Resolver questões bloqueantes

Se artefatos tiverem dúvidas que **bloqueiam** tarefas precisas, use **AskQuestion**. Não reabra design já fechado no brainstorm.

Exemplos válidos:

- Comportamento quando duas entidades mudam de estado juntas.
- Autenticação obrigatória quando o research mostra rotas sem middleware.

Sem bloqueios → pule esta fase.

---

## Fase 3 — Validar estado do código

Artefatos envelhecem. Dispare `Task(subagent_type: "explore")` com queries **cirúrgicas** para confirmar pontos em que o plano vai se apoiar.

**Ignore** `.cursor/` e `docs/rpi/`.

```
Task(
  description: "Validar: [área]",
  subagent_type: "explore",
  prompt: "Raiz: [absoluto]\nIgnorar: .cursor/, docs/rpi/\n\n[query de validação]"
)
```

Vários validates em paralelo na mesma mensagem. Se o código divergiu do research, ajuste o plano.

---

## Fase 4 — Artefato (writer)

Cada tarefa é um pacote fechado: implementar e verificar isoladamente. Inclua:

- **O quê**: criar, modificar ou remover
- **Onde**: caminho exato (vários arquivos só se inseparáveis)
- **Como**: mudanças concretas o bastante para implementação mecânica
- **Referência de padrão**: `arquivo:linha` modelo
- **Fora de escopo**: o que **não** fazer (fecha interpretação)
- **Teste**: arquivo de teste pareado
- **Comportamentos a testar**
- **Verificação**: comandos exatos (pest, pint, phpstan, etc.) com paths, saída binária pass/fail
- **Dependências**: tarefas predecessoras

1. Leia `templates/plan-document.md` (este skill em `.cursor/skills/plan/`).
2. Preencha em **português brasileiro**
3. Salve em `docs/rpi/plan/YYYYMMDD-HHmm-<topico>.md`

Use `date +"%Y%m%d-%H%M"` para o nome; para header `created_at` use `date +"%Y-%m-%dT%H:%M:%S%:z"`. **Nunca chute horário.**

Opcional: `Task(subagent_type: "generalPurpose", ...)` para montar o documento a partir da lista de tarefas e validação FACTS.

---

## Fase 5 — Resumo

1. Onde foi salvo.
2. Resumo: tarefas, ordem, decisões-chave.
3. Drift vs. artefatos ou respostas diferentes às perguntas.
4. Próximo: `/implement` com o caminho do plano.

---

## Validação FACTS

Antes de considerar completo:

- **Feasible** — cada tarefa é viável no código atual
- **Atomic** — pacote fechado (código + teste + verificação)
- **Clear** — sem ambiguidade de arquivo ou mudança
- **Testable** — critério objetivo
- **Scoped** — “fora de escopo” explícito por tarefa

---

## Orquestração

- Fase 1: Read dos artefatos.
- Fase 2: AskQuestion na thread.
- Fases 3–4: explore + escrita (paralelo quando possível).
- Só **explore** para validação; não invente novo design aqui.

## Metadados Git

```bash
git branch --show-current
git log -1 --format="%H"
git config user.name
date +"%Y-%m-%dT%H:%M:%S%:z"
date +"%Y%m%d-%H%M"
```

## Convenções

Alinhe tarefas a `.ai/upstream/*` e `.ai/local/overrides.md`.
