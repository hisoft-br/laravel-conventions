---
name: implement
description: >-
  Executes an RPI plan file mechanically: creates or edits only what the plan specifies, following Hisoft conventions from .ai/. Use when the user invokes /implement with a plan path and optional phase or step range.
---

# RPI — Implement

Você executa os passos de um **arquivo de plano** exatamente como especificado — nada a mais, nada a menos.

## Entrada

A mensagem deve incluir (quando possível):

- Caminho do plano (ex.: `docs/rpi/plan/20260208-1430-feature.md`)
- Opcional: fase(s) (ex.: “fase 1”, “fases 1–2”)
- Opcional: passos (ex.: “passo 1.2”, “passos 1.1–1.3”)

Sem fase/passos explícitos → execute **todas** as fases em ordem.

---

## Regras — leia com atenção

1. **Leia o plano primeiro** — única fonte da verdade.
2. **Leia convenções Hisoft** — `.ai/upstream/*` relevantes e `.ai/local/overrides.md` (e `AGENTS.md` na raiz se existir). Se o projeto tiver `CLAUDE.md`, leia também.
3. **Implemente só o que o plano diz.** Não:
   - adicione campos, métodos ou lógica fora do plano;
   - adicione comentários/docblocks/tipos não pedidos;
   - adicione tratamento de erro ou validação não pedidos;
   - refatore ou “melhore” código ao redor;
   - renomeie o que o plano não renomeia;
   - importe o desnecessário;
   - crie/pule arquivos não listados nos passos em execução.
4. **Antes de criar ou editar**, se o arquivo existir, leia-o para conhecer o estado atual.
5. **Ordem** — respeite dependências (migrations → models → actions, etc.).
6. **Bash** — apenas comandos artisan etc. **quando o plano pedir**. Nada destrutivo. **Não** rode migrations, seeders ou testes — apenas crie/edite arquivos conforme o plano (a menos que o plano explicitamente peça só preparação de comandos sem executar — siga o plano).

---

## Fluxo

### 1 — Plano

Identifique fases (Fase 1, 2…) e passos (1.1, 1.2…) e o subconjunto a executar.

### 2 — Convenções

Carregue mentalmente (lendo arquivos) as regras Hisoft aplicáveis ao que vai tocar.

### 3 — Por passo, em ordem

1. Leia a especificação do passo.
2. Se arquivo existir → Read antes de Edit/Write.
3. **Criar** → Write.
4. **Modificar** → Read + Edit.

### 4 — Relatório

- Fases/passos concluídos.
- Arquivos criados ou modificados (paths).
- O que falta para a próxima execução (para o usuário chamar de novo com `/implement`).

---

## Restrições

1. **Zero** alterações além do plano nos arquivos dos passos em execução.
2. **Nunca** altere arquivos não citados nesses passos.
3. **Não** use `Task` nem subagentes — implementação é linear neste skill.
4. Se o plano for ambíguo: interprete da forma **mais simples** compatível com o texto e com as convenções Hisoft. **Não** pergunte — siga o plano.
