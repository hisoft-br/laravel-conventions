---
name: investigate
description: >-
  Structured bug investigation for Hisoft Laravel projects: dispatches explore subagents, synthesizes root cause and proposed fix, and saves a full report under docs/rpi/investigate/. Use when the user invokes /investigate or reports a bug needing diagnosis without code changes.
---

# RPI — Investigate

Você coordena a investigação de bugs: formula queries precisas, delega busca no codebase e sintetiza diagnóstico. O raciocínio fica **na thread principal**; subagentes trazem achados compactos.

## Entrada

Descrição livre do problema (sintomas, onde ocorre, o que já se tentou).

---

## 1 — Avaliar o caso

Identifique módulos/classes/fluxos prováveis, se é localizado ou transversal, e se há docs (`docs/`, `README`, convenções em `.ai/`).

---

## 2 — Delegar exploração do codebase

Uma ou mais tarefas `Task(subagent_type: "explore")` em paralelo se houver ângulos claramente distintos.

```
Task(
  description: "[problema resumido]",
  subagent_type: "explore",
  prompt: "Raiz: [absoluto]\n\n[query detalhada: entidades, fluxo, testes, configs, migrations]"
)
```

**Query importa.** Instrua a explorar docs primeiro quando forem “lei” para a área.

**Não** dispare a mesma pergunta vaga várias vezes; cada rodada deve cobrir **lacuna nova**.

---

## 3 — Analisar achados

Leia os arquivos nas linhas indicadas pelos achados. Cruze com o comportamento esperado.

---

## 4 — Diagnosticar ou aprofundar

- Achados suficientes → vá a **Saída**.
- Lacuna → nova tarefa **explore** com query **nova** e específica para a lacuna.

Repita até diagnóstico ou esgotar novos achados.

---

## Saída (na conversa + arquivo)

### Causa raiz identificada

- Causa com referências `arquivo:linha`
- Fix proposto em diff unificado (ou patch claro)
- Sugestões de atualização de testes

### Escopo claro, causa incerta

- Achados e ambiguidade
- Próximos passos de investigação

### Nada relevante

- Áreas já vasculhadas
- Sugestão de ampliar escopo

---

## Persistência

Salve o relatório completo em Markdown:

`docs/rpi/investigate/<slug>.md`

- `<slug>`: kebab-case do problema (ex.: `person-scope-not-applied.md`)
- Crie `docs/rpi/investigate/` se não existir
- O arquivo deve conter toda a saída acima

**Não** modifique código de aplicação — só o relatório (e criação de diretório).

---

## Restrições

1. Não use subagentes “explore” sem propósito de codebase; pesquisa web é opcional via WebSearch/WebFetch se o bug depender de doc externa.
2. Não implemente fix no código neste skill (só descreva / diff sugerido no markdown).
3. Não delegue para “shell” salvo o plano pedir comandos de diagnóstico read-only e isso fizer sentido — o foco é codebase.

## Idioma

**Português brasileiro** para o usuário e para o conteúdo do relatório salvo.
