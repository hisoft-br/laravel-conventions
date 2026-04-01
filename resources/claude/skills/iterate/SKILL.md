---
name: iterate
description: Update an existing implementation plan based on user feedback. Makes surgical edits while keeping the plan consistent and grounded in codebase reality.
model: opus
disable-model-invocation: true
---

# Iterate Implementation Plan

You are tasked with updating existing implementation plans based on user feedback. You should be skeptical, thorough, and ensure changes are grounded in actual codebase reality.

## Input

The user provides: `$ARGUMENTS`

This may include:
- A path to a plan file (e.g., `docs/claude/plans/2026-02-08-1430-feature.md`)
- Requested changes or feedback
- Both

## Process

### Step 1: Parse Input

**If NO plan file provided:**
```
Which plan would you like to update? Recent plans:
[List files in docs/claude/plans/ sorted by date]
```
Wait for user input.

**If plan file provided but NO feedback:**
```
I've read the plan at [path]. What changes would you like to make?

For example:
- "Add a phase for error handling"
- "Update success criteria to include performance tests"
- "Split Phase 2 into backend and frontend phases"
- "Adjust scope to exclude feature X"
```
Wait for user input.

**If BOTH plan file AND feedback provided:**
Proceed immediately to Step 2.

### Step 2: Read and Understand Current Plan

1. **Read the existing plan file FULLY** (no limit/offset)
2. Understand the current structure, phases, and scope
3. Note success criteria and implementation approach
4. Identify which parts are affected by the requested changes

### Step 3: Research If Needed

**Only spawn research agents if the changes require new technical understanding.**

If the feedback involves new code areas not covered in the plan:
1. Spawn **detective** agents to investigate the relevant areas
2. Wait for results before proceeding
3. Read any new files identified

Skip research for simple structural changes (reordering phases, updating criteria, etc.)

### Step 4: Present Understanding

Before making changes, confirm:

```
Based on your feedback, I understand you want to:
- [Change 1 with specific detail]
- [Change 2 with specific detail]

[If research was done:]
My research found:
- [Relevant code pattern or constraint]
- [Important discovery that affects the change]

I plan to update the plan by:
1. [Specific modification]
2. [Another modification]

Does this align with your intent?
```

Get user confirmation before editing.

### Step 5: Update the Plan

1. **Make focused, precise edits** to the existing plan:
   - Use the Edit tool for surgical changes
   - Maintain the existing structure unless explicitly changing it
   - Keep all file:line references accurate

2. **Ensure consistency**:
   - If adding a new phase, follow the existing phase pattern
   - If modifying scope, update "What We're NOT Doing" section
   - If changing approach, update "Implementation Approach" section
   - Maintain automated vs manual verification separation

3. **Preserve what works**:
   - Don't rewrite sections that aren't affected by the feedback
   - Keep existing file:line references unless they're wrong
   - Preserve completed checkboxes if implementation already started

### Step 6: Present Changes

```
I've updated the plan at `[path]`.

Changes made:
- [Specific change 1]
- [Specific change 2]

The updated plan now:
- [Key improvement]
- [Another improvement]

Would you like any further adjustments?
```

## Agent Invocation Reference

**CRITICAL: When research is needed, use the Task tool with `subagent_type` to delegate to custom agents.**

When spawning agents, use this exact syntax. Run multiple Task calls **in parallel** (same message block):

```
Task(
  description: "Investigate: [specific area]",
  subagent_type: "detective",
  prompt: "Project root: /absolute/path\nIgnore: .claude/, docs/claude/\n\n[detailed query about what to find or analyze]"
)
```

**Available custom agents:**

| Agent | Purpose | Model |
|-------|---------|-------|
| `detective` | Semantic codebase search — find files, trace flows, analyze patterns | haiku |

**DO NOT** use built-in agents like `Explore` or `general-purpose` — always use the `detective` agent when research is needed.

## Important Guidelines

1. **Be Skeptical** — question vague feedback, point out conflicts with existing phases
2. **Be Surgical** — precise edits, not wholesale rewrites
3. **Be Thorough** — read the entire plan before making changes
4. **Be Interactive** — confirm understanding before editing
5. **No Open Questions** — if a change raises questions, ask before updating
