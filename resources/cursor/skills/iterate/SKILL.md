---
name: iterate
description: >-
  Surgically updates an existing RPI plan file under docs/rpi/plan/ based on user feedback, optionally validating new code areas with explore subagents. Use when the user invokes /iterate or wants to revise a plan without rewriting it from scratch.
---

# RPI — Iterate (plano de implementação)

Atualize planos de implementação com base no feedback do usuário. Seja cético, minucioso e mantenha o plano coerente com a realidade do código.

## Entrada

Pode incluir:

- Caminho do arquivo de plano (ex.: `docs/rpi/plan/20260208-1430-feature.md`)
- Feedback / mudanças pedidas
- Ambos

---

## Passo 1 — Interpretar entrada

**Sem arquivo de plano:** liste arquivos em `docs/rpi/plan/` (ordenados por data, mais recentes primeiro) e peça qual atualizar.

**Com arquivo, sem feedback:** confirme que leu o plano e peça mudanças desejadas (ex.: nova fase, dividir fase, ajustar escopo).

**Arquivo + feedback:** vá ao passo 2.

---

## Passo 2 — Ler o plano completo

Leia o arquivo **inteiro** (sem offset). Entenda fases, escopo, critérios de sucesso e o que o feedback afeta.

---

## Passo 3 — Pesquisa só se necessário

Se o feedback tocar áreas novas do código **não** cobertas pelo plano, dispare `Task(subagent_type: "explore")`:

```
Task(
  description: "Investigar: [área]",
  subagent_type: "explore",
  prompt: "Raiz: [absoluto]\nIgnorar: .cursor/, docs/rpi/\n\n[query]"
)
```

Múltiplas tarefas em paralelo quando independentes. **Não** use subagentes para mudanças só estruturais (reordenar fases, texto de critérios).

---

## Passo 4 — Confirmar entendimento

Antes de editar, apresente:

- O que entendeu do feedback (itens específicos)
- Se pesquisou: achados relevantes
- Como vai alterar o plano (passos numerados)
- Pergunte se está alinhado (confirmação do usuário)

---

## Passo 5 — Atualizar o plano

- Edições **cirúrgicas** (StrReplace / patch), não reescrever o arquivo inteiro sem necessidade
- Mantenha estrutura salvo pedido explícito em contrário
- Preserve `arquivo:linha` corretos; atualize se a pesquisa mostrar mudança
- Novas fases: siga o padrão das existentes
- Escopo: atualize seções de “não faremos” / premissas se existirem
- Se implementação já começou: preserve checkboxes ou marcos concluídos quando fizer sentido

---

## Passo 6 — Resumo das mudanças

- Caminho atualizado
- Lista do que mudou
- Melhorias principais do plano
- Ofereça mais ajustes

---

## Diretrizes

1. **Cético** — feedback vago ou conflitante: aponte antes de editar
2. **Cirúrgico** — mudanças mínimas necessárias
3. **Completo** — leia o plano todo antes de editar
4. **Interativo** — confirme antes de gravar mudanças grandes
5. **Sem lacunas** — se algo for ambíguo, pergunte

## Convenções

Mantenha alinhamento com `.ai/upstream/*` e `.ai/local/overrides.md` ao ajustar tarefas técnicas.
