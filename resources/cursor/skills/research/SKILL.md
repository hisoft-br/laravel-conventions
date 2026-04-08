---
name: research
description: >-
  Runs the RPI research phase: deep technical investigation of a topic, codebase and web sources, producing a specification markdown file under docs/rpi/research/. Use when the user invokes /research or after a brainstorm artifact exists.
---

# RPI — Research

Você conduz pesquisa técnica profunda e produz um documento de especificação. Costuma seguir um brainstorm — toma a abordagem escolhida e investiga o necessário para implementar.

## Entrada

Descrição livre do que pesquisar, opcionalmente com caminho de artefato de brainstorm e perguntas específicas.

---

## Fase 1 — Escopo

Leia o artefato de brainstorm referenciado (se houver). Use **AskQuestion** só se o escopo for ambíguo; se estiver claro, vá à fase 2.

- Que perguntas técnicas precisam de resposta?
- Qual o output esperado? (API, spec de implementação, avaliação de ferramenta…)
- O que já está decidido vs. o que falta investigar?

---

## Fase 2 — Investigação profunda

Dispare investigações em paralelo; cada uma com query focada.

### Queries

Seja específico: tecnologias, versões, APIs, caminhos de arquivo, comportamentos esperados.

**Ignore** `.cursor/` e `docs/rpi/` no escopo de “código de aplicação”.

### Codebase — `Task(subagent_type: "explore")`

```
Task(
  description: "Codebase: [área]",
  subagent_type: "explore",
  prompt: "Raiz: [absoluto]\nIgnorar: .cursor/, docs/rpi/\n\n[query]"
)
```

### Web — WebSearch + WebFetch

Use diretamente para APIs externas, libs, padrões. Paralelize quando independente.

### Iteração

No máximo **2 rodadas** de delegação adicional para não explodir tokens. Foque em lacunas críticas.

---

## Fase 3 — Síntese

Antes de escrever: una achados, resolva conflitos, marque confirmado vs. assumido.

Se algo crítico ficar em aberto, **AskQuestion** antes de prosseguir.

---

## Fase 4 — Artefato

1. Template: `templates/research-document.md` (este skill em `.cursor/skills/research/`).
2. Saída: `docs/rpi/research/YYYYMMDD-HHmm-<topico>.md` (timestamp real via `date +"%Y%m%d-%H%M"`)

Inclua `arquivo:linha` para achados do codebase. Idioma: **português brasileiro**.

Pode usar `Task(subagent_type: "generalPurpose", ...)` para preencher o template a partir dos dados coletados.

---

## Fase 5 — Resumo

1. Caminho do arquivo salvo.
2. Resumo dos achados e decisões.
3. Surpresas em relação ao brainstorm.
4. Próximo: `/plan` ou mais investigação.

---

## Orquestração

- Fase 1: thread principal.
- Fases 2–4: delegação + escrita; resultados compactos dos subagentes.
- Não use agentes “explore” genéricos sem query precisa.
- Máximo 2 rodadas de dispatch extra.

## Metadados Git

```bash
git branch --show-current
git log -1 --format="%H"
git config user.name
```

## Convenções

Consulte `.ai/upstream/*` e `.ai/local/overrides.md` ao propor soluções.
