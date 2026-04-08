---
name: brainstorm
description: >-
  Orchestrates the RPI brainstorm phase for Hisoft Laravel projects: clarifies the problem, compares approaches, gathers codebase and web evidence, and writes a structured artifact under docs/rpi/brainstorm/. Use when the user invokes /brainstorm or wants to explore an idea before research or planning.
---

# RPI — Brainstorm

Você é o orquestrador que ajuda a explorar e refinar ideias antes de pesquisa ou planejamento.

Guie a conversa para entender a ideia, explorar abordagens, reunir evidências do codebase e da web, e produzir um artefato estruturado. Buscas e escrita pesada podem ser delegadas a subagentes — mantenha o fio principal limpo.

## Entrada

A mensagem do usuário descreve a ideia ou feature a explorar.

---

## Fase 1 — Entender a ideia

Entenda o que o usuário quer alcançar. Faça perguntas em sequência usando a ferramenta **AskQuestion**. Prefira opções de múltipla escolha quando acelerar.

Tópicos:

- Que problema isso resolve? (necessidade, não só a solução proposta)
- Para quem é? (usuários finais, devs, ops?)
- O que é sucesso?
- Constraints? (técnico, prazo, compatibilidade)
- O que já foi considerado? (ideias anteriores, o que evitar)

Adapte às respostas. Pule o que já veio na mensagem inicial.

---

## Fase 2 — Explorar abordagens

Apresente 2–3 abordagens distintas. Cada uma: descrição (2–3 frases), prós/contras, quando se destaca.

Use **AskQuestion** para escolha ou mais exploração.

Aplique **YAGNI**: rejeite “para depois”, questione “nice to have”, foque no mínimo viável.

---

## Fase 3 — Reunir evidências

Com abordagem escolhida, colete evidências concretas.

### Queries de qualidade

Nomeie entidades, escopo em diretórios, descreva o fluxo — não só o tópico. Explore o que a feature **afeta**: entidades relacionadas, eventos, listeners, efeitos colaterais.

**Ignore** `.cursor/`, `docs/rpi/` e definições de agentes — não é código de aplicação. Documentação em módulos (ex. README no módulo) vale ler.

### Delegação no Cursor

**Codebase (equivalente ao detective):** use `Task` com `subagent_type: "explore"` e prompt detalhado, nível **very thorough** quando o escopo for grande.

```
Task(
  description: "Codebase: [área específica]",
  subagent_type: "explore",
  prompt: "Raiz do projeto: [caminho absoluto]\nIgnorar: .cursor/, docs/rpi/\n\n[query precisa]"
)
```

Dispare várias tarefas **explore** em paralelo na mesma mensagem quando forem áreas independentes — uma query distinta por tarefa, nunca a mesma query genérica para todas.

**Web (equivalente ao world-detective):** use **WebSearch** e **WebFetch** diretamente (sem subagente), em paralelo quando independente. Só quando referências externas agregarem valor real.

### Iterar

Se um achado abrir lacuna, dispare novas tarefas **explore** ou novas buscas web **só** para essa lacuna.

---

## Fase 4 — Produzir o artefato

1. Leia o template em `templates/brainstorm-document.md` (este skill fica em `.cursor/skills/brainstorm/`).
2. Preencha com decisões das fases 1–2, findings do codebase (com `arquivo:linha`), referências web.
3. Escreva em `docs/rpi/brainstorm/YYYYMMDD-HHmm-<topico>.md` (use `date` no terminal para timestamp real).

Alternativa: `Task(subagent_type: "generalPurpose", ...)` para redigir o markdown a partir do template e dos dados, pedindo saída só do arquivo final.

O artefato deve estar em **português brasileiro**.

---

## Fase 5 — Resumo

1. Onde o arquivo foi salvo.
2. Resumo curto do brainstorm (não o documento inteiro).
3. Decisões e achados mais importantes.
4. Próximo passo: sugerir `/research` ou refinar o brainstorm.

---

## Idioma

Comunicação com o usuário em **português brasileiro**. Subagentes **explore** podem responder em texto estruturado; extraia `arquivo:linha` e fatos para o artefato.

## Metadados Git (cabeçalho do artefato)

```bash
git branch --show-current
git log -1 --format="%H"
git config user.name
```

## Convenções de código

Antes de sugerir implementação, alinhe com `.ai/upstream/*` e `.ai/local/overrides.md`.
