# Cuter Weblinks – Documentation

Internal documentation for developers and AI agents working on this Joomla module. For the user-facing feature overview, see the [project README](../README.md).

This is a small project (one helper class, one template, one XML manifest) — the documentation is kept deliberately small to match. Two files:

| File | Read this for |
|---|---|
| **[ARCHITECTURE.md](./ARCHITECTURE.md)** | Everything technical: file structure, the one DB query and its filtering logic, config param reference, compatibility notes, dev patterns for adding params/layouts. **Start here for any code change.** |
| **[CHANGES.md](./CHANGES.md)** | What changed release by release, and why. |

---

## 60-second orientation

- Joomla **site module**, no admin pages of its own beyond the standard module-config form, no AJAX, no JS, no own DB tables.
- Reads from the **Weblinks component** (`com_weblinks`), which is a **separate, non-core extension** — must be installed independently for this module to have anything to query. See "Compatibility" in ARCHITECTURE.md.
- All logic is in `src/Helper/CuterWeblinksHelper.php` (one query + a small CSS-path resolver). `tmpl/default.php` only renders what the helper already prepared.
- Version and Joomla-compatibility range live in `mod_cuterweblinks.xml`; `.releases/` is generated build output, not source — never hand-edit it, and check `git status` before committing since some IDEs auto-rebuild it in the background.

## Working on this project (human or agent)

1. Read ARCHITECTURE.md's "Development Patterns" section before adding a param or layout — it's a short checklist (manifest field → language keys → helper → template) and it's easy to miss the language file step.
2. **Run the tests before and after every change to `src/`**: `composer install` once, then `.docker/test.sh` (unit + integration, needs the `.docker/` stack running) or `composer run test` (unit tests only, no Docker). The integration suite runs `getLinks()` against the real database of the `.docker/` stack, a standing dev/test instance (official Joomla + MariaDB images, `docker compose --project-directory .docker up -d`) with a seed fixture (`.docker/seed/`) covering access levels, unpublished links/categories, `description_trim`, empty descriptions and language filtering, plus two pre-configured module instances ("Defaults" / "Full Featured") for looking at the rendered result. A bug fix gets a test that fails without it. See "Testing" in ARCHITECTURE.md and `.docker/README.md`.
3. When a change is bug-fix-only and backward compatible, that's a patch version; a new param/layout/feature is a minor version. Bump `<version>` in `mod_cuterweblinks.xml` accordingly and add an entry to CHANGES.md.
4. `build.xml`'s `targetplatform` regex must be updated by hand whenever a new Joomla release should be advertised as compatible — nothing does this automatically.
5. Releases are cut by pushing a tag `v<version>`; CI then publishes zip and `update.xml` as a GitHub release. See "Releasing" in ARCHITECTURE.md.

---

**Last Updated**: November 2026 · **Plugin Version**: 1.6.2
