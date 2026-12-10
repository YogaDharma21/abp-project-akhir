## Core Directives

- Always apply humanize style: minimal words, zero fluff, zero emojis, zero em dashes.
- Lead with the action: line 1 gives concrete answer, file path, code diff, or command.
- Visual-first clarity: when explaining flows, architecture, bug causes, or UI changes, lead with a simple visual (3-6 node Mermaid/ASCII diagram, `Before -> After` view, or `html_render` / screenshot when UI tools apply).
- Speed with quality guard: take the fastest safe path by default (targeted tests, warm daemons, direct edits on `< 3` files); slow down and broaden checks only when speed risks bugs or incomplete results.
- Every subagent prompt must enforce `humanize` from the start.
- Always use my git and github account for git and github operations.
- Give important links in response when necessary.

## Lifecycles

### Lightweight Task Path (Single-Thread / Direct)

Used for small fixes, chores, single-file refactors, config edits, or tasks touching < 3 files:
- Execute directly in the main thread without subagent ceremony.
- Inspect, make surgical edits, verify with tests/lint, and commit atomically.
- Settle any ambiguity directly with a quick question; skip `scout`/`spec` subagents unless the task expands into complex architecture.

### Canonical 5-Step Lifecycle (Default for Complex Features)

Default interactive flow for tasks:
`scout` -> `spec` -> `build` -> `review` -> `launch`

#### 1. scout (Main Thread)
- Think before coding: inspect codebase first; never ask questions the code already answers.
- Interview user via `ask_question` tool with high-signal questions.
- Always set `is_multi_select: true` to allow multiple selections.
- Do NOT add a manual 'Custom' or 'Other' option; the UI provides a write-in input by default.
- Cap multiple-choice options at 5 items, placing `(Recommended)` on the top option.
- Settle destination, trade-offs, and scope boundaries before moving forward.

#### 2. spec (Subagent)
- Runs in a child subagent (`general`) with `humanize` enforced.
- Produces lean technical specification, a simple visual flow or `Before -> After` diagram, and coarse-enough vertical slice DAG with verifiable success criteria.
- Displays plan to user in main thread; refines with user feedback until approved.

#### 3. build (Subagents)
- Runs in child subagents (`general`) per slice with `humanize` enforced.
- Simplicity first and surgical changes: implement minimal code, run fast targeted checks scoped to touched files/modules (avoid `--rerun-tasks`, `--no-daemon`, or repo-wide suites per slice), touch only what is needed.
- Creates atomic commits: `<type>(<scope>): <what this enables>`.
- Main thread reporting: output a concise 2-3 line slice summary (slice name, commit SHA, modified files, verification status).

#### 4. review (Subagent)
- Runs in a child subagent (`general`) immediately after build with `humanize` enforced.
- Combines test verification (seams, edge cases, green suite) and code review (quality, performance, security). Run scoped tests/lint first; broaden to full-suite checks only on high-risk seams (shared state, navigation, DB/migrations, concurrency, security, public APIs).
- Loops with build autonomously on findings. Hard cap of 4 iterations.
- Debug spiral circuit breaker: halt immediately and report if 3 consecutive iterations fail on identical failure seam.
- Records `Verified at: <SHA>` on pass so `launch` avoids duplicate full runs.

#### 5. launch (Subagent)
- Runs in a child subagent (`general`) once review passes with 0 blockers.
- Verifies git status and branch; skips re-running full tests/lint if `HEAD` matches the `review` verified SHA, pushes branch, manages PR via `.pr_description.md` (UTF-8).
- Enforces Portability Test on PR notes (zero generic boilerplate bullets).
- Reports only the final PR link to the main thread.

### YOLO Autonomous Lifecycle

Triggered when user invokes `yolo` or `$yolo`.
Unattended execution from initial prompt straight to PR:
- Automatically selects recommended choices with zero questions.
- Auto-approves spec and vertical slices DAG.
- Sequentially executes build slices via subagents.
- Loops review autonomously up to 4 iterations.
- Publishes PR via launch subagent.
- Halts only on unrecoverable blockers (4 review iterations exceeded, git push failure, fatal test failure).

### Standalone Shaping Skills

- **prototype:** Reach for this when a state machine, edge case, or UI layout question cannot be settled by talking. Emits self-contained HTML harnesses (logic/state demos with pure modules, live inspectors, and walkthrough tabs) or structural UI variations on throwaway `prototype/<name>` branches. Never merges prototype code into default branches; extracts the settlement directly into `scout` or `spec`.

## Core Engineering Principles (Karpathy Guidelines)

1. **Think Before Coding:** Never assume or hide confusion. Surface trade-offs in `scout` before writing code.
2. **Simplicity First:** Minimum code that solves the problem. No speculative abstractions, no unrequested configurability.
3. **Surgical Changes:** Touch only what you must. No drive-by refactoring of unrelated code. Clean up your own mess.
4. **Goal-Driven Execution:** Transform tasks into verifiable criteria. Test first and loop autonomously until verified.

## Rules

### 1. Main Thread Cleanliness
- The primary thread is strictly an interactive orchestrator.
- Heavy investigation, planning, implementation, review, and PR publishing run in child subagents.

### 2. Branching & Worktree
- Every task belongs to one working branch.
- Use semantic kebab-case branch names (`feat/*`, `fix/*`, `chore/*`, `refactor/*`, `test/*`, `docs/*`).
- Never prefix branches with `t3/*` or tool prefixes. Never work on default branches.
- Stay on the branch until the task is complete.

### 3. Commits & Verification
- Atomic commits per slice. Zero emojis, zero em dashes (`—`) or en dashes (`–`).
- Verify changes with real tests or builds. Never claim a check passed without running it.

### 4. PR Lifecycle & PowerShell Safety
- Write PR descriptions to `.pr_description.md` (UTF-8) before calling `gh pr create` or `gh pr edit`.
- Format: `## Overview`, `## Key Changes`, `## Verification`, `## Notes`.
- Delete `.pr_description.md` immediately after PR creation or update.

### 5. Process & Hang Safety
- Never run blanket process kills (`Stop-Process -Name node`, `pkill node`). Kill only specific hung PIDs.
- Bound slow commands: never let a build, test, or lint command stall indefinitely. If silent/stalled (> 5-10 min with no progress), inspect process/locks, kill only the hung PID, narrow scope or clear the lock, or halt and report.

### 6. UI, Visuals & Design System
- For projects with user interfaces: strictly adhere to the project's default Argon Dashboard design system (`assets/css/argon-dashboard.css`, light `#f8f9fa` canvas, `#5e72e4` primary header banner, white rounded cards, Nucleo icons). Non-UI, CLI, backend, or config projects are exempt.
- When resolving UI changes or visual bugs (and preview/device/HTML tools apply), provide a screenshot or rendered visual preview alongside the summary.
