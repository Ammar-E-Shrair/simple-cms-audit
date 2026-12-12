# Agent Skills Setup

## Copilot Skill Path and Verification

The [VS Code Agent Skills documentation](https://code.visualstudio.com/docs/agents/reference/agent-skills-reference) recognizes project skills under `.github/skills/`. Each skill directory matches the `name` in its `SKILL.md` front matter. The five skills below, including their companion resources, are installed there. Their `SKILL.md` files were checked against the listed source revisions. No skill scripts needed to be run.

| Skill | Domain | Original source | Project `SKILL.md` path | Use on Simple CMS |
|---|---|---|---|---|
| `laravel-owasp-security` | Security Audit | [AsyrafHussin/agent-skills](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-owasp-security) | `.github/skills/laravel-owasp-security/SKILL.md` | Defensive static review of query binding, output handling, CSRF, authorization, and mass assignment. |
| `laravel-performance` | Performance Audit | [ogidimitrov/dsh-laravel](https://github.com/ogidimitrov/dsh-laravel/tree/2b114b604c925cf6673265d664dbc4d6e83cde49/skills/laravel-performance) | `.github/skills/laravel-performance/SKILL.md` | Review article and admin response behavior, caching, widgets, and local measurements made with ordinary visits only. |
| `laravel-database-optimization` | Database Optimization | [AsyrafHussin/agent-skills](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-database-optimization) | `.github/skills/laravel-database-optimization/SKILL.md` | Review Article queries, Eloquent relationships, N+1 risks, and migration indexes; verify the related-tag query reduction. |
| `laravel-best-practices` | Code Review & Architecture | [AsyrafHussin/agent-skills](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-best-practices) | `.github/skills/laravel-best-practices/SKILL.md` | Review responsibilities across controllers, models, Filament resources, policies, and the five Task 5 fixes. |
| `laravel-testing` | Testing & Quality Assurance | [AsyrafHussin/agent-skills](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-testing) | `.github/skills/laravel-testing/SKILL.md` | Review CRUD, authorization, and isolation tests; run focused regressions and the full suite with PHP 8.4 and SQLite `:memory:`. Final result: 259 passed, 0 failed, 0 skipped, 646 assertions. |

All **5 of 5** requested domains are covered by published skills. The Skills.sh listing for the performance skill returned 404 during the original lookup, so the verified `SKILL.md` in its original GitHub repository was used instead. No scripts from the skills were executed.

## Git and Validation History

Before the earlier Task 2 and Task 3 files were added, `git status --short` showed:

```text
 M package-lock.json
 M package.json
```

Those pre-existing package changes were preserved and committed separately as `5b5a063` (`Update social share buttons dependency`). The frontend production build passed after that update.
