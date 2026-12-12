# Testing and Quality Assurance Report

**Skill used:** `laravel-testing`
**Scope:** `tests/Feature/AdminCrudTest.php`, `tests/Feature/AdminTest.php`, `tests/Feature/FrontendTest.php`, `tests/Feature/CmsFeaturesTest.php`, `tests/Feature/SecurityTest.php`, `tests/Feature/SecurityHardeningTest.php`, `tests/Feature/StatsOverviewTest.php`, `tests/Unit/ArticleTest.php`, `tests/Pest.php`, and `phpunit.xml`.

## Environment and Isolation

- PHP **8.4.28** was run from the WinGet installation. Its package directory was added to the current terminal's `PATH`; `PHPRC` pointed to that installation's `simple-cms.ini`.
- `php --ini` confirmed that `simple-cms.ini` was loaded and no additional INI files were parsed.
- `php --ri pdo_sqlite` confirmed PDO SQLite support; SQLite library version **3.54.1**.
- `phpunit.xml` sets `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`. `tests/Pest.php` applies `RefreshDatabase` to feature and unit tests, so the suite used an isolated in-memory database.

## Task 5 Regression Tests

The focused regression tests were first run before the fixes to confirm the defects. The selected four test files reported **7 expected failures and 89 passes** (96 tests; 259 assertions). Failures covered the stale view-count response, the two dashboard-window counts, the unchanged RSS build date, Arabic reading time, and the redundant tag query.

After the fixes, the four selected files passed: **96 passed (268 assertions)**. The RSS timestamp case was then strengthened to assert exact frozen-time values and passed separately: **1 passed (6 assertions)**.

The final full run used PHP 8.4.28 and `simple-cms.ini`:

| Command | Result |
|---|---|
| `php artisan test` | **259 passed, 0 failed, 0 skipped (649 assertions)**; exit code 0; 21.65 seconds |

`pint --test` was run on the same nine PHP files at pre-fix commit `5b5a063` and on the current worktree. Every remaining fixer candidate was present in the baseline; no new candidate was introduced. The current run no longer reports the baseline `trailing_comma_in_multiline` candidate in `ArticleView.php` or `fully_qualified_strict_types` in `ArticleTest.php`. The remaining candidates are pre-existing formatting issues, so no broad formatting was applied. Pint still exits non-zero.

The five new regression cases verify:

- The response shows 1 and then 2 views for distinct IPs; repeating an IP does not increase the count.
- 400 unmarked Arabic words, 400 English words, and 400 fully vocalized Arabic words each produce a two-minute reading estimate.
- In the `related()` call, the loaded-tags path uses 1 SQL statement instead of 2 before the fix; the unloaded fallback still uses 2. Both paths return the same related-article IDs.
- Both dashboard widgets include the start of the chosen 30-calendar-day window and exclude a view one second before it.
- RSS `lastBuildDate` advances from 11:00 to 12:00 UTC after an excerpt update, while `pubDate` remains 10:00 UTC.

Existing tests also cover article CRUD and slug validation (`AdminCrudTest.php:92-159`), publishing, drafts, and view recording (`FrontendTest.php`), search and wildcard handling (`CmsFeaturesTest.php:140-188`), and role-based permissions (`AdminTest.php:26-94`, `AdminCrudTest.php:445-470,525-540,659-670`).

## Preserved Task 3 and Task 4 Test Evidence

Earlier full suite result before Task 5: **254 passed, 0 failed, 0 skipped (623 assertions)**.

For isolated Task 4 exploration, PHP 8.4.28 and the same in-memory SQLite configuration were used. A temporary exploratory test file was run and removed; it made no lasting test or application changes.

| Earlier check | Result |
|---|---:|
| Initial exploratory run before adding the legacy-cycle case | 4 tests, 34 assertions |
| Exploratory views, nested-page cycles, page restore, and media checks (final run) | 5 tests, 38 assertions |
| `CmsFeaturesTest.php --filter=trash` | 7 tests, 18 assertions |
| `AdminCrudTest.php --filter=Pages` | 11 tests, 35 assertions |
| `AdminCrudTest.php --filter=media` | 3 tests, 6 assertions |
| Unique test cases across those runs | 26 tests, 97 assertions, 0 failures, 0 skipped |
| All executions including reruns of the exploratory test | 30 executions, 131 assertions, all passed |
| Final temporary Task 4 hypothesis check | 5 tests, 27 assertions, all passed |

The exploratory checks confirmed visible counter values of `0` versus one stored view on the first request, `1` versus two stored views for a new IP, and no increment for a repeated IP. They also confirmed direct-child page display, rejection of invalid parent selections, rejection of a text MIME upload, and removal of both media row and file on deletion.

An initial diagnostic attempt treated Filament's table paginator as a collection; the inspection was corrected. This was a tooling mistake, not an application failure.
