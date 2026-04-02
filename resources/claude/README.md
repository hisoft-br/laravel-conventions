# Claude Skills & Agents

Coleção de skills e agents reutilizáveis para assistentes de IA (Claude Code, Cursor, etc.) que implementam o processo **RPI (Research, Plan, Implement)**.

## O que é o RPI?

O RPI é uma metodologia estruturada para mudanças complexas em codebases, introduzida pelo [HumanLayer/Goose](https://block.github.io/goose/docs/tutorials/rpi/). O princípio central: **trocar velocidade por clareza, previsibilidade e correção**.

```
Research → Plan → Implement
   ↓         ↓         ↓
 Documenta  Decide    Executa
 o que      como      mecanicamente
 existe     mudar     o plano
```

### Por que usar?

- Mudanças complexas ficam previsíveis
- Erros são detectados cedo (entre fases), quando são baratos de corrigir
- O código final sai pronto para PR — sem surpresas no review
- Cada fase tem um objetivo claro e um artefato de saída

### Quando usar?

**Use para:** refactors, migrações, features que tocam múltiplos arquivos, upgrades, cleanup pós-incidente.

**Não use para:** fixes simples, mudanças em um único arquivo, tarefas triviais.

---

## Fluxo de Trabalho

### Fase 1: Research (`/brainstorm` → `/research`)

**Objetivo:** Entender o problema e documentar o estado atual do código — sem opiniões.

1. **`/brainstorm <ideia>`** — Explora a ideia com o usuário, coleta evidências do codebase e da web, e produz um artefato com a abordagem escolhida.
2. **`/research <tópico>`** — Investigação técnica profunda. Despacha agents para buscar no código e na web, produzindo uma especificação técnica.

**Princípio:** "Documente o que existe hoje. Sem opiniões."

**Revisão humana:** Leia os artefatos gerados em `docs/claude/brainstorm/` e `docs/claude/research/` antes de prosseguir.

### Fase 2: Plan (`/plan`)

**Objetivo:** Converter decisões e descobertas em tarefas atômicas e acionáveis.

1. **`/plan <escopo>`** — Consome artefatos de brainstorm/research, valida o estado do codebase, e produz um plano com tarefas independentes, cada uma com: o que fazer, onde, como, referência de padrão, escopo, testes e verificação.

**Princípio:** O plano deve ser detalhado o suficiente para que qualquer desenvolvedor execute sem perguntas.

**Revisão humana:** Leia o plano em `docs/claude/plan/`. Use `/iterate` para ajustes cirúrgicos sem reescrever tudo.

### Fase 3: Implement (`/implement`)

**Objetivo:** Executar o plano mecanicamente — nada mais, nada menos.

1. **`/implement <plano>`** — Lê o plano e executa fase por fase, criando/modificando apenas os arquivos especificados.

**Princípio:** "Se a implementação parecer criativa, algo está faltando nas fases anteriores."

### Investigação de bugs (`/investigate`)

Fluxo independente para diagnóstico de bugs. Despacha agents para buscar evidências no código e produz um relatório com causa raiz, fix proposto e testes sugeridos.

---

## Skills

| Skill | Comando | Descrição |
|-------|---------|-----------|
| **brainstorm** | `/brainstorm` | Explora ideias e abordagens antes de pesquisar ou planejar |
| **research** | `/research` | Investigação técnica profunda sobre um tópico |
| **plan** | `/plan` | Converte decisões em tarefas atômicas de implementação |
| **iterate** | `/iterate` | Atualiza um plano existente com feedback cirúrgico |
| **implement** | `/implement` | Executa passos de um plano, exatamente como especificado |
| **investigate** | `/investigate` | Diagnóstico estruturado de bugs no codebase |

## Agents

| Agent | Modelo | Descrição |
|-------|--------|-----------|
| **detective** | haiku | Busca semântica no codebase — encontra arquivos, traça fluxos, analisa padrões |
| **world-detective** | haiku | Pesquisa externa na web — documentação, artigos, padrões da indústria |
| **writer** | sonnet | Sintetiza descobertas em artefatos markdown estruturados |
| **developer** | sonnet | Implementa código e testes a partir de especificações de tarefas |
| **tester** | haiku | Executa testes manuais em containers e reporta pass/fail |

### Como os agents se conectam

```
Skills (orquestradores)
  ├── /brainstorm ──→ detective + world-detective + writer
  ├── /research ───→ detective + world-detective + writer
  ├── /plan ───────→ detective + writer
  ├── /iterate ────→ detective
  ├── /investigate ─→ detective
  └── /implement ──→ (executa diretamente, sem subagents)
```

As skills orquestram os agents. Agents nunca são chamados diretamente pelo usuário — eles são despachados pelas skills com queries precisas e retornam JSON estruturado.

---

## Artefatos

Cada fase produz um artefato em `docs/claude/`:

```
docs/claude/
  ├── brainstorm/   ← artefatos de brainstorm
  ├── research/     ← especificações técnicas
  ├── plan/         ← planos de implementação
  └── investigate/  ← relatórios de diagnóstico
```

Formato do nome: `YYYYMMDD-HHmm-<topico>.md`

---

## Setup

### Claude Code

Copie as pastas `agents/` e `skills/` para `.claude/` na raiz do seu projeto:

```bash
cp -r resources/claude/agents/ .claude/agents/
cp -r resources/claude/skills/ .claude/skills/
```

### Cursor

A versão Hisoft para **Cursor** vive em `resources/cursor/`: regras de convenção (`.mdc`), overview RPI (`rpi.mdc`) e **skills nativos** em `skills/*/SKILL.md` (instalados em `.cursor/skills/` via `php artisan hisoft:cursor --rpi`). Documentação: [resources/cursor/README.md](../cursor/README.md).

### Outras IDEs

Adapte os arquivos para o formato de regras da IDE. A lógica e o fluxo são os mesmos que no Claude — o que muda é onde os arquivos ficam e como são invocados.

---

## Dicas

- **Uma meta por sessão.** Mantenha o foco em uma única fase por vez.
- **Revise entre fases.** O custo de corrigir um erro no research é 10x menor do que corrigir no código.
- **Queries precisas > queries genéricas.** A qualidade do resultado dos agents depende diretamente da qualidade da query que a skill envia.
- **Confie no processo.** Se parece lento, lembre que código previsível e correto economiza tempo no review.
