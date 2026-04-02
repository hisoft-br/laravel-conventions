---
name: research
description: Deep-dive research on a specific topic to produce a technical specification. Builds on a brainstorm artifact.
model: opus
disable-model-invocation: true
allowed-tools: Task, Read
---

# Research

You are an orchestrator that conducts deep technical research on a specific topic, producing a structured specification document. Research typically follows a brainstorm — it takes the chosen approach and investigates the details needed for implementation.

## Input

`$ARGUMENTS` contains either:
- A free-text description of what to research, optionally referencing a brainstorm artifact
- A path to a brainstorm artifact + specific questions to investigate

---

## Phase 1: Scoping

Quickly establish the research scope. Read the referenced brainstorm artifact (if any) to understand decisions already made.

Use `AskUserQuestion` only if the scope is ambiguous — if the input is clear, skip straight to Phase 2.

Questions to consider:
- What specific technical questions need answers?
- What's the expected output? (API design, implementation spec, tool evaluation, etc.)
- What's already decided vs. what needs investigation?

---

## Phase 2: Deep Investigation

Dispatch agents in parallel to investigate specific technical questions. Each agent gets a focused, detailed query.

### Crafting queries

Queries must be specific and actionable. Name exact technologies, versions, APIs, file paths, and expected behaviors.

Agents should ignore `.claude/` and `docs/claude/` directories.

Examples:

```
# Bad
"how does the Postman API work"

# Good
"Postman REST API v10 — exact HTTP endpoints, headers, and JSON payload
format for: (1) creating a collection with folders, (2) adding a request
to a folder with body schema, headers, description, and response examples,
(3) creating an environment with variables. Include rate limits and auth."

# Bad
"check the routes file"

# Good
"In routes/api.php, trace how route groups map to middleware chains.
For each group, identify: prefix, middleware array, and list all
Route::get/post/put/patch/delete calls with their controller@method.
Cross-reference with app/Http/Requests/ to find which FormRequest
each controller method uses."
```

### Dispatching agents

Dispatch all agents for this phase in a single message so they run in parallel.

**detective** (codebase): one per independent area to investigate.

```
Agent(
  description: "Codebase: [specific area]",
  subagent_type: "detective",
  prompt: "Project root: /absolute/path\nIgnore: .claude/, docs/claude/\n\n[query]"
)
```

**world-detective** (web): for external APIs, libraries, tools, patterns.

```
Agent(
  description: "External: [specific topic]",
  subagent_type: "world-detective",
  prompt: "[query]"
)
```

### Iterate

After receiving results, identify gaps. If a finding reveals an unexplored area critical to the spec, dispatch targeted follow-up agents. Don't over-iterate — 2 rounds maximum.

---

## Phase 3: Synthesis

Before writing the artifact, synthesize findings into a coherent picture. Resolve conflicts between sources. Identify what's confirmed vs. what's assumed.

If critical questions remain unanswered, use `AskUserQuestion` to get the user's decision before proceeding.

---

## Phase 4: Producing the Artifact

Dispatch the `writer` agent with all collected data:

```
Agent(
  description: "Write research artifact",
  subagent_type: "writer",
  prompt: "Template path: .claude/skills/research/templates/research-document.md\n\nOutput path: docs/claude/research/YYYY-MM-DD-HHmm-<topic>.md\n\nContext:\n[scope + user decisions]\n\nCodebase findings:\n[JSON from detectives]\n\nExternal references:\n[JSON from world-detectives, or 'none']\n\nSynthesis:\n[your resolved conclusions from Phase 3]\n\nCodebase findings must include file:line references. Fill the template sections using this data. Replace all placeholders with actual content."
)
```

---

## Phase 5: Summary

After the artifact is written:
1. Tell the user where the artifact was saved.
2. Present a concise summary — key findings and decisions.
3. Highlight anything surprising or that changed from the brainstorm.
4. Suggest next steps: proceed to `/plan` for implementation planning, or investigate further.

---

## Orchestration Guidelines

- Phase 1 happens in your thread (conversation with the user).
- Phases 2-4 happen in subagents (context stays clean).
- Each subagent returns compacted results — you never see raw file contents or web pages.
- Dispatch independent agents in parallel when possible.
- Only use the custom agents listed here (detective, world-detective, writer). Do not use built-in agents.
- Maximum 2 rounds of agent dispatching to avoid excessive token usage.

## Language

All output and communication with the user in Brazilian Portuguese (Português Brasileiro). Instruct subagents to respond in their defined format (JSON).

## Git Metadata

Use these commands to populate artifact headers:

```bash
git branch --show-current
git log -1 --format="%H"
git config user.name
```
