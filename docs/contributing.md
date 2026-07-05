# Contributing

BellBee is developed milestone by milestone, with each milestone
building strictly on top of the previous one. Before contributing:

1. Read [`docs/architecture.md`](architecture.md) to understand the
   bootstrap flow, the Application container, service providers, and
   hook registrars.
2. Read [`docs/coding-standards.md`](coding-standards.md).
3. Check [`docs/roadmap.md`](roadmap.md) to see what milestone is
   currently in progress and what's intentionally out of scope.

## Workflow

1. Fork/branch from the current state of the repository.
2. Run `composer install && npm install`.
3. Make your change.
4. Before opening a PR, run all of the following and ensure they
   pass:
   ```bash
   composer analyse
   composer cs-check
   composer test
   npm run lint:js
   npm run lint:css
   npm run build
   ```
5. Open a PR with a clear description of:
   - What changed and why.
   - Which milestone/issue it relates to.
   - Any architectural decisions worth calling out.

## Ground Rules

- **Don't jump ahead of the current milestone.** If you have an idea
  for Milestone 4 while Milestone 2 is in progress, open an issue
  instead of implementing it early — later milestones may change the
  APIs earlier work depends on.
- **Don't put optional functionality in the core theme.** Forms,
  SEO, analytics, and similar features belong in companion plugins,
  not `app/`.
- **Prefer official WordPress APIs** over custom reimplementations.
- **Preserve backwards compatibility** whenever a refactor allows
  for it; call out breaking changes explicitly when it doesn't.
- **No placeholder/TODO code** merged into the main branch — if
  something is incomplete, it stays in a feature branch.

## Reporting Issues

Please include:

- WordPress version, PHP version, active page builder (if any).
- Steps to reproduce.
- Expected vs. actual behavior.
- Whether the issue reproduces with only BellBee active (no other
  plugins) — this helps isolate theme vs. plugin conflicts quickly.
