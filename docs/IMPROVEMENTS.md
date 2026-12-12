# Task 5 Improvements

| Issue | Change | Files | Evidence before | Evidence after | Verification |
|---|---|---|---|---|---|
| Article view count was stale in the response that recorded the view. | Increment the loaded `views_count` only after a new, deduplicated view is saved. | `app/Http/Controllers/Frontend/ArticleController.php`; `tests/Feature/FrontendTest.php` | First request displayed 0 with 1 stored view; a new IP displayed 1 with 2 stored views. | New IP requests display 1/1 and 2/2; repeating the same IP leaves the display and stored count at 2. | Focused and full test suites passed; existing deduplication behavior remains. |
| Arabic reading time was undercounted. | Count Unicode letters and numbers after stripping HTML and retain the 200-words-per-minute calculation. | `app/Models/Article.php`; `tests/Unit/ArticleTest.php` | 400 Arabic words produced 0 counted words and 1 minute; 400 English words produced 400 and 2 minutes. | Both 400-word samples produce 2 minutes. | Focused and full test suites passed. |
| Related-article lookup queried IDs for already-loaded tags. | Use loaded tag model keys where available and retain a query fallback for unloaded relations. | `app/Models/Article.php`; `tests/Unit/ArticleTest.php` | The `related()` call used 2 SQL statements for an article whose tags were already loaded; related IDs were `[2]`. | The loaded-tags path uses 1 statement; the unloaded fallback uses 2; both return the same related IDs. | Regression test measures the 2-to-1 query-count change for the loaded relation and verifies the unchanged fallback and result IDs. |
| Dashboard widgets disagreed at the 30-day boundary. | Define the window as today plus the previous 29 calendar dates in the application timezone and share one Eloquent scope. | `app/Models/ArticleView.php`; `app/Filament/Widgets/ArticleViewsChart.php`; `app/Filament/Widgets/TopArticlesTable.php`; `tests/Feature/StatsOverviewTest.php` | At `2026-12-12 15:00:00`, a `2026-11-12 18:00:00` view counted 0 in the chart and 1 in the table. | Both widgets include a view exactly at the start and exclude a view one second before it. | Frozen-time regression test passed. |
| RSS `lastBuildDate` did not change when an article description changed. | Derive the channel date from the latest `updated_at` among included articles; leave item `pubDate` tied to `published_at`. | `resources/views/feeds/rss.blade.php`; `tests/Feature/CmsFeaturesTest.php` | The description changed while `lastBuildDate` remained `Thu, 10 Dec 2026 10:00:00 +0000`. | In a frozen-time test, `lastBuildDate` changes from 11:00 to 12:00 UTC; `pubDate` remains 10:00 UTC and the updated description is present. | Regression test passed with exact timestamp assertions. |

## Final Validation

- PHP 8.4.28 ran with the WinGet `simple-cms.ini`; PDO SQLite was enabled (SQLite 3.54.1).
- `phpunit.xml` isolated tests on SQLite `:memory:`.
- Focused regression tests passed, followed by the full suite: **259 passed, 0 failed, 0 skipped (648 assertions)**.
- CPU and memory usage were not measured. No exploit requests or load tests were run.
