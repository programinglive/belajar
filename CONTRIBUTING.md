# Contributing to Belajar

Thanks for contributing to **Belajar**, ProgramingLive's social learning platform.

Know the current state before you start: the landing page, login, and registration are implemented, while the course catalog, lessons, enrollment, progress tracking, social timeline, and portfolios are **planned, not implemented yet**. See [`PRD.md`](./PRD.md) for the product direction, and keep copy and code aligned with what actually exists.

## Local Development

Prerequisites: PHP 8.3+, Composer 2, Node.js 20+, and a database (MySQL, PostgreSQL, or SQLite).

1. Fork or clone the repository. The default branch is `master`.
2. Install dependencies: `composer install` and `npm ci`.
3. Configure the environment: `cp .env.example .env` then `php artisan key:generate`, and set your database values in `.env`.
4. Prepare the schema: `php artisan migrate --seed`.
5. Run the full stack (Laravel server, queue listener, and Vite together): `composer run dev`.

## Tests

- Run the suite with `npm test`, or `composer test` for the parallel Paratest run.
- Format PHP code with Laravel Pint: `vendor/bin/pint`.
- The test suite uses `.env.testing`; keep factories and fixtures deterministic.

## Coding Standards

- Follow the existing Laravel 12 + Inertia.js v2 + React 19 + Tailwind CSS v4 patterns; shared UI primitives live under `resources/js/Components` (shadcn/ui).
- Keep TypeScript clean — `npm run build` runs `tsc` before Vite.
- Label planned features as planned in public copy; never present roadmap items as shipped.

## Branch Strategy

- Branch from `master` using `feature/short-description`, `fix/issue-id`, or `docs/short-description`.
- Rebase (`git pull --rebase origin master`) before opening a pull request.

## Commit Messages

- Follow [Conventional Commits](https://www.conventionalcommits.org/), enforced by commitlint and husky.
- Examples: `feat: add lesson preview page`, `fix: correct login validation message`.
- Releases are cut by maintainers with `@programinglive/commiter`: `npm run release:patch`, `npm run release:minor`, or `npm run release:major` from `master`.

## Pull Requests

- Run `npm test` and `npm run build` before requesting review.
- Reference related issues in the PR description; add screenshots for UI changes.
- Beginner-friendly work is tracked with the `good first issue` label — code readability improvements, starter exercise expansion, and beginner-friendly inline comments are welcome starting points.

## License

By contributing, you agree that your contributions will be licensed under the [MIT License](./LICENSE).