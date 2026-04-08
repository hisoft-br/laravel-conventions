# Cursor — Convenções Hisoft e fluxo RPI

Este diretório contém os **artefatos de origem** que o comando `php artisan hisoft:cursor` copia para o projeto consumidor:

- Regras de convenções Laravel Hisoft (`hisoft-api.mdc`, `hisoft-inertia.mdc`)
- Fluxo **RPI** como regra sempre ativa (`rpi.mdc`) + **Cursor Skills** nativos (`skills/<fase>/SKILL.md`)

A coleção equivalente para **Claude Code** (agents + skills) permanece em `resources/claude/`. O fluxo RPI é o mesmo; no Cursor as fases são **skills** descobertos automaticamente (como na documentação oficial do Cursor), com invocação **`/fase`** no chat.

## O que é o RPI?

Metodologia estruturada para mudanças complexas ([referência Goose/HumanLayer](https://block.github.io/goose/docs/tutorials/rpi/)): **trocar velocidade por clareza, previsibilidade e correção**.

```text
Research → Plan → Implement
   ↓         ↓         ↓
 Documenta  Decide    Executa
 o que      como      mecanicamente
 existe     mudar     o plano
```

**Use para:** refactors, migrações, features multi-arquivo, upgrades, pós-incidente.  
**Evite para:** fixes triviais ou mudança em um único arquivo.

## Estrutura no pacote

```text
resources/cursor/
  hisoft-api.mdc
  hisoft-inertia.mdc
  rpi.mdc                 # overview (alwaysApply após instalar)
  skills/
    brainstorm/SKILL.md + templates/brainstorm-document.md
    research/SKILL.md   + templates/research-document.md
    plan/SKILL.md       + templates/plan-document.md
    iterate/SKILL.md
    implement/SKILL.md
    investigate/SKILL.md
```

## Instalação no projeto Laravel

```bash
# Convenções + RPI (recomendado para Cursor)
php artisan hisoft:cursor --api --rpi
# ou
php artisan hisoft:cursor --inertia --rpi

# Somente RPI (se as convenções já estiverem cobertas por outra regra)
php artisan hisoft:cursor --rpi

# Modo interativo: tipo do projeto + pergunta se deseja instalar RPI
php artisan hisoft:cursor
```

Opções:

| Opção | Efeito |
|--------|--------|
| `--api` | Copia `hisoft-api.mdc` → `.cursor/rules/hisoft.mdc` |
| `--inertia` | Copia `hisoft-inertia.mdc` → `.cursor/rules/hisoft.mdc` |
| `--rpi` | Copia `rpi.mdc` → `.cursor/rules/` e `skills/` → `.cursor/skills/` (recursivo) |
| `--force` | Sobrescreve sem confirmar |

**Pré-requisito:** publique as convenções em `.ai/` antes (para o conteúdo das regras fazer sentido):

```bash
php artisan vendor:publish --tag=hisoft-api
# ou --tag=hisoft-inertia
```

## Como usar no Cursor (skills nativos)

O Cursor carrega skills de `.cursor/skills/` automaticamente. Cada skill tem `name` no frontmatter (ex.: `brainstorm`).

1. **`rpi.mdc`** fica em `.cursor/rules/` com `alwaysApply: true` — o modelo vê o panorama do RPI.
2. No chat, use **comandos com barra**, como no Claude Code:
   - `/brainstorm` — explorar ideia → `docs/rpi/brainstorm/`
   - `/research` — pesquisa técnica → `docs/rpi/research/`
   - `/plan` — plano com tarefas atômicas → `docs/rpi/plan/`
   - `/iterate` — ajustar plano existente
   - `/implement` — executar o plano de forma estrita
   - `/investigate` — diagnóstico de bug → `docs/rpi/investigate/`
3. Também é possível anexar o skill como contexto com **`@brainstorm`**, **`@plan`**, etc.

Templates (por skill):

- `.cursor/skills/brainstorm/templates/brainstorm-document.md`
- `.cursor/skills/research/templates/research-document.md`
- `.cursor/skills/plan/templates/plan-document.md`

## Mapeamento Claude → Cursor

No Claude Code, **skills** orquestram **agents** nomeados. No Cursor, o conteúdo equivalente está em **SKILL.md**; subagentes built-in substituem agents custom:

| Claude (conceito) | No Cursor |
|-------------------|-----------|
| `detective` (codebase) | `Task(subagent_type: "explore")` com prompt preciso |
| `world-detective` (web) | **WebSearch** / **WebFetch** |
| `writer` (artefato) | **Write** ou `Task(subagent_type: "generalPurpose")` |
| Skill `/implement` | Skill `implement` — sem subagentes; execução linear |

## Artefatos gerados

```text
docs/rpi/
  brainstorm/
  research/
  plan/
  investigate/
```

Convenção de nome sugerida: `YYYYMMDD-HHmm-<topico>.md` (use `date` no terminal para timestamp real).

## Fluxo sugerido (fases)

```mermaid
flowchart LR
  subgraph phase1 [Fase1]
    B[Brainstorm]
    R[Research]
  end
  subgraph phase2 [Fase2]
    P[Plan]
    I[Iterate]
  end
  subgraph phase3 [Fase3]
    M[Implement]
  end
  B --> R
  R --> P
  P --> I
  I --> M
  Inv[Investigate] -.-> B
```

**Investigate** é um fluxo paralelo para bugs (não substitui Research/Plan).

## Prioridade com convenções Hisoft

Ao gerar código, o agente deve respeitar:

1. `.ai/local/*` (prioridade)
2. `.ai/upstream/*`
3. `AGENTS.md` na raiz do app
4. Regra `.cursor/rules/hisoft.mdc` (globs por tipo de projeto)

## Compatibilidade com outros caminhos

O Cursor também pode carregar skills de `.claude/skills/` ou `~/.cursor/skills/`; este pacote instala em **`.cursor/skills/`** no repositório do app para versionar o fluxo RPI com o projeto.

## Referência cruzada

- Documentação do mesmo processo no ecossistema Claude: [resources/claude/README.md](../claude/README.md)
