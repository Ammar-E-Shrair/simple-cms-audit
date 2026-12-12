# Performance Review Report

**Skill used:** `laravel-performance`
**Scope:** Local measurements for `/articles`, `/admin`, and `/admin/articles`; review of `app/Http/Controllers/Frontend/ArticleController.php`, `app/Filament/Widgets/StatsOverview.php`, `app/Filament/Widgets/ArticleViewsChart.php`, `app/Filament/Widgets/TopArticlesTable.php`, and `app/Filament/Resources/Articles/Tables/ArticlesTable.php`.

| Issue | File & Line | Severity | Suggested Solution | Evidence & Status |
|---|---|---|---|---|
| Admin requests had high local TTFB. The measurements confirm delay but do not identify its cause or establish an SLA violation. | `app/Filament/Widgets/StatsOverview.php:25-86`; `app/Filament/Widgets/ArticleViewsChart.php:27-50` | Low — local observation; profiling is needed to isolate a cause. | Profile route execution, database queries, and widget initialization with representative data before selecting an optimization, then repeat the measurements. | Three ordinary authenticated visits were measured after one warm-up visit. Exact results are below. No post-fix timing run was made. |
| The chart and table used different lower bounds for “the last 30 days.” | `app/Models/ArticleView.php:37-39`; `app/Filament/Widgets/ArticleViewsChart.php:29-42`; `app/Filament/Widgets/TopArticlesTable.php:22-27` | Low — inconsistent dashboard figures; fixed and regression-tested. | Use one application-timezone calendar-date scope for both widgets. | Before the fix, at `2026-12-12 15:00:00`, a view at `2026-11-12 18:00:00` produced chart `0` and table `1`. The user-defined window is the current calendar day plus the previous 29 calendar days. After the fix, the regression test places a view at the inclusive start and another one second before it; both widgets count `1`, excluding the earlier view. |

## Authentication and Page Verification

The prior browser measurements were made with an authenticated admin session. Both `/admin` and `/admin/articles` returned HTTP 200, retained the requested final path, and displayed the expected dashboard or Articles page, including the admin navigation and `Avatar of Admin`. Neither route redirected to `/admin/login`. The three-visit measurements described below predate the Task 5 code changes; administrative HTTP timings were **not remeasured after the fixes**.

One ordinary warm-up visit was followed by three visits to each route. `transferSize` is the document transfer size including transport headers; body size is the encoded response body. Times are milliseconds:

| Requested path | HTTP status for each visit | Final path | Transfer / body size per visit (bytes) | TTFB samples; median | `loadEventEnd` samples; median |
|---|---|---|---:|---:|---:|
| `/admin` | 200, 200, 200 | `/admin` | 71,647 / 71,347 | 3,146, 3,407, 3,463; **3,407** | 3,341, 3,569, 3,629; **3,569** |
| `/admin/articles` | 200, 200, 200 | `/admin/articles` | 137,225 / 136,925 | 1,335, 2,404, 2,463; **2,404** | 2,657, 2,625, 2,658; **2,657** |

The earlier `/articles` run returned HTTP 200 with median TTFB **859 ms** and median load time **927 ms**; the article list was empty. Article lists were also empty during the later admin run. Some Filament sections still showed `Loading...` in screenshots, so `loadEventEnd` does not mean every Livewire interaction had completed. These measurements do not separate PHP time from JavaScript or network time.

**CPU use: not measured. Memory use: not measured.** No load test or query profiler was run. The Task 5 relation regression test measured the `related()` query count decreasing from 2 to 1 when tags were already loaded; the unloaded fallback remains at 2 statements. This is a query-count improvement, not a measured latency improvement. The possible `LIKE` scaling concern is documented in `DATABASE_REPORT.md`; no current slowdown was measured.
