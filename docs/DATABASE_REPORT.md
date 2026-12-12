# Database Optimization Report

**Skill used:** `laravel-database-optimization`
**Scope:** `app/Models/Article.php`, `app/Models/ArticleView.php`, `app/Http/Controllers/Frontend/ArticleController.php`, `app/Http/Controllers/Frontend/SearchController.php`, `app/Filament/Widgets/TopArticlesTable.php`, `app/Filament/Resources/Articles/Tables/ArticlesTable.php`, and migrations for articles, article views, and the article-tag pivot.

| Issue | File & Line | Severity | Suggested Solution | Evidence & Status |
|---|---|---|---|---|
| Article search uses `LIKE '%term%'` on the title, excerpt, and long-text content, then sorts with a `CASE` expression. A normal B-tree index cannot serve a leading-wildcard search, and the articles migration has no full-text index. | `app/Models/Article.php:192-208`; `database/migrations/2025_12_08_111944_create_articles_table.php:11-24` | Low — potential scaling concern only; no current slowdown was established. | If the dataset grows, evaluate a database-appropriate full-text index (or SQLite FTS5) while preserving a compatible path for unsupported database environments. | The scan pattern is confirmed by code. The local article lists were empty; no query plan or search latency was measured. `tests/Feature/CmsFeaturesTest.php:140-188` covers search results, ranking, and literal `%` and `_` handling. |
| Before Task 5, `ArticleController@show` eager-loaded tags and `Article::related()` then queried the same tag IDs again. | `app/Http/Controllers/Frontend/ArticleController.php:34`; `app/Models/Article.php:168-182` | Low — one avoidable SQL statement on each tagged article request. | Reuse IDs from the loaded tags relation when available and keep a lazy-query fallback when the relation is not loaded. | Before the fix, the `related()` call used 2 SQL statements for an article with loaded tags. After the fix, it uses 1; the unloaded fallback still uses 2. The regression test verifies identical related-article IDs in both paths. This is query-count evidence, not a latency measurement. |

## Tag Query Evidence

The eager-load query retrieves tag records for display:

```sql
select "tags".*, "article_tag"."article_id" as "pivot_article_id", "article_tag"."tag_id" as "pivot_tag_id"
from "tags" inner join "article_tag" on "tags"."id" = "article_tag"."tag_id"
where "article_tag"."article_id" in (1)
```

Before Task 5, `related()` then issued this redundant ID-only query:

```sql
select "tags"."id" from "tags"
inner join "article_tag" on "tags"."id" = "article_tag"."tag_id"
where "article_tag"."article_id" = ?
```

The post-fix `related()` call uses the loaded models' keys and issues one statement instead of two. The regression test confirms the related article IDs are unchanged and that a model without loaded tags still uses the fallback query (two statements for that method call).

## Index and N+1 Review

- No confirmed N+1 issue was identified in the reviewed article paths. `ArticleController` eager-loads `category` and `tags` (`app/Http/Controllers/Frontend/ArticleController.php:34`), and the Filament table applies eager loading for visible relationship columns (`vendor/filament/tables/src/Concerns/HasRecords.php:40-52`).
- The articles migration defines a compound `(is_published, published_at)` index (`database/migrations/2025_12_08_111944_create_articles_table.php:23`).
- The article views migration defines `(article_id, viewed_at)` (`database/migrations/2025_12_08_213017_create_article_views_table.php:18`).
- The article-tag pivot uses a compound key (`database/migrations/2026_10_22_000002_create_tags_table.php:21`).
- Task 5 adds `ArticleView::withinLast30CalendarDays()` (`app/Models/ArticleView.php:37-39`) and uses it in both dashboard widgets so their date boundary is consistent.

No `EXPLAIN` plans or database migrations were run or changed during this review.
